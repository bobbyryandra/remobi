<?php
// Fix all show pages: add ax-table__row, ax-table__td, ax-table__head classes
$base = __DIR__ . '/resources/views';
$fixed = 0;

// Get all show.blade.php
$files = glob($base . '/*/show.blade.php');
sort($files);

foreach($files as $path) {
    $f = str_replace($base . '/', '', $path);
    $content = file_get_contents($path);
    $original = $content;
    
    // Skip if already has ax-table__row
    if(strpos($content, 'ax-table__row') !== false) {
        continue;
    }
    
    // Skip if no table at all
    if(strpos($content, '<table') === false) {
        continue;
    }
    
    // Step 1: Wrap each <table class="ax-table" with ax-table-wrap if not already
    if(strpos($content, 'ax-table-wrap') === false) {
        $parts = explode('<table class="ax-table"', $content);
        if(count($parts) > 1) {
            $new = $parts[0];
            for($i = 1; $i < count($parts); $i++) {
                $part = $parts[$i];
                $new .= '<div class="ax-table-wrap"><table class="ax-table';
                $close = strrpos($part, '</table>');
                if($close !== false) {
                    $before = substr($part, 0, $close);
                    $after = substr($part, $close + 8);
                    $new .= $before . '</table></div>' . $after;
                } else {
                    $new .= $part;
                }
            }
            $content = $new;
        }
    }
    
    // Step 2: Ensure ax-table--compact exists
    if(strpos($content, 'ax-table--compact') === false && strpos($content, 'ax-table ') !== false) {
        $content = str_replace('<table class="ax-table"', '<table class="ax-table ax-table--compact"', $content);
    }
    
    // Step 3: Add ax-table__head to <thead> or first <tr> if contains <th>
    // Pattern: if <th> exists but no <thead>, wrap first <tr>...</tr> with <thead class="ax-table__head">
    if(strpos($content, '<th') !== false && strpos($content, 'ax-table__head') === false) {
        // Find first occurrence of <tr>...<tr/> or <tr>...</tr>
        if(preg_match('/(<tr[^>]*>.*?<\/tr>)/s', $content, $m, PREG_OFFSET_CAPTURE)) {
            $first_tr = $m[0][0];
            $pos = $m[0][1];
            // Check if this row has <th>
            if(strpos($first_tr, '<th') !== false) {
                $content = substr($content, 0, $pos) . '<thead class="ax-table__head">' . $first_tr . '</thead>' . substr($content, $pos + strlen($first_tr));
            }
        }
    }
    
    // Step 4: Replace <tr> with <tr class="ax-table__row"> (only in tbody context)
    // Use regex to replace <tr> that comes after <tbody> or </thead>
    $content = preg_replace_callback(
        '/(<tbody[^>]*>|<\/thead>)([^<]*<tr[ >])/s',
        function($m) {
            return $m[1] . str_replace('<tr ', '<tr class="ax-table__row" ', $m[2]);
        },
        $content
    );
    // Also replace standalone <tr> (not inside thead)
    $content = preg_replace('/(?<!<\/thead>[\s\S]*?)(<tr[ >])/', '<tr class="ax-table__row" ', $content);
    
    // Step 5: Replace <td> with <td class="ax-table__td">
    $content = str_replace('<td>', '<td class="ax-table__td">', $content);
    $content = str_replace('<td ', '<td class="ax-table__td" ', $content);
    
    // Step 6: Replace <th> with <th class="ax-table__th">
    $content = str_replace('<th>', '<th class="ax-table__th">', $content);
    $content = str_replace('<th ', '<th class="ax-table__th" ', $content);
    
    if($content !== $original) {
        file_put_contents($path, $content);
        echo "✅ $f\n";
        $fixed++;
    } else {
        if(strpos($original, 'ax-table__row') !== false) {
            echo "⏭️  $f (already fixed)\n";
        } else {
            echo "⚠️  $f (no change)\n";
        }
    }
}
echo "\n✅ Fixed $fixed files\n";
