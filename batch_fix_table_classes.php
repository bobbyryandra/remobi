<?php
// Fix all show pages: add proper Vireo table classes
$base = __DIR__ . '/resources/views';
$fixed = 0;

// Get all show.blade.php
$files = glob($base . '/*/show.blade.php');
foreach($files as $path) {
    $f = str_replace($base . '/', '', $path);
    $content = file_get_contents($path);
    $original = $content;
    
    // Skip if already has ax-table__row (means already fixed)
    if(strpos($content, 'ax-table__row') !== false) {
        continue;
    }
    
    // Skip if no <table class="ax-table"
    if(strpos($content, '<table class="ax-table"') === false) {
        continue;
    }
    
    // Fix 1: Ensure ax-table-wrap exists around each table
    // Split by <table class="ax-table" and wrap each
    $parts = explode('<table class="ax-table"', $content);
    if(count($parts) <= 1) continue;
    
    $new = $parts[0];
    for($i = 1; $i < count($parts); $i++) {
        $part = $parts[$i];
        // Add opening wrapper
        $new .= '<div class="ax-table-wrap"><table class="ax-table';
        // Find closing </table>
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
    
    // Fix 2: Add ax-table--compact if missing
    if(strpos($content, 'ax-table--compact') === false) {
        $content = str_replace('<table class="ax-table"', '<table class="ax-table ax-table--compact"', $content);
    }
    
    // Fix 3: Replace bare <tr> with <tr class="ax-table__row">
    // But NOT inside <thead> or <tfoot>
    // Simple: replace <tr> that are direct children of <tbody> or after <thead>
    $content = preg_replace_callback(
        '/(<tbody[^>]*>|<thead[^>]*>)(.*?)(<\/tbody>|<\/thead>)/s',
        function($matches) {
            $tag = $matches[1];
            $body = $matches[2];
            $close = $matches[3];
            // Replace <tr> with <tr class="ax-table__row"> only in tbody
            if(strpos($tag, '<tbody') !== false) {
                $body = str_replace('<tr>', '<tr class="ax-table__row">', $body);
                $body = str_replace('<tr ', '<tr class="ax-table__row" ', $body);
            }
            // Replace <td> with <td class="ax-table__td">
            $body = str_replace('<td>', '<td class="ax-table__td">', $body);
            $body = str_replace('<td ', '<td class="ax-table__td" ', $body);
            // Replace <th> with <th class="ax-table__th">
            $body = str_replace('<th>', '<th class="ax-table__th">', $body);
            $body = str_replace('<th ', '<th class="ax-table__th" ', $body);
            // Add thead wrapper if missing and first row has <th>
            if(strpos($tag, '<thead') === false && strpos($body, '<th') !== false) {
                // Wrap first row(s) with thead
                // Find first </tr> after first <tr
                $first_tr_end = strpos($body, '</tr>');
                if($first_tr_end !== false) {
                    $first_row = substr($body, 0, $first_tr_end + 5);
                    $rest = substr($body, $first_tr_end + 5);
                    $body = '<thead class="ax-table__head">' . $first_row . '</thead>' . $rest;
                }
            }
            return $tag . $body . $close;
        },
        $content
    );
    
    // Fix 4: Replace remaining <tr> outside tbody/theader (shouldn't be any, but just in case)
    if(strpos($content, '<tr>') !== false || strpos($content, '<tr ') !== false) {
        $content = str_replace('<tr>', '<tr class="ax-table__row">', $content);
        $content = str_replace('<tr ', '<tr class="ax-table__row" ', $content);
    }
    
    // Fix 5: Replace remaining <td> outside tbody
    $content = str_replace('<td>', '<td class="ax-table__td">', $content);
    $content = str_replace('<td ', '<td class="ax-table__td" ', $content);
    
    // Fix 6: Replace remaining <th>
    $content = str_replace('<th>', '<th class="ax-table__th">', $content);
    $content = str_replace('<th ', '<th class="ax-table__th" ', $content);
    
    if($content !== $original) {
        file_put_contents($path, $content);
        echo "✅ $f\n";
        $fixed++;
    } else {
        // Check why no change
        if(strpos($original, 'ax-table__row') !== false) {
            echo "⏭️  $f (already fixed)\n";
        } else {
            echo "⚠️  $f (no change)\n";
        }
    }
}
echo "\n✅ Fixed $fixed files\n";
