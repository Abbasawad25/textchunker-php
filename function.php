<?php
function split_article($text, $num_parts = 5) {
    $clean_text = $text;

    // count words
    $words = preg_split('/\s+/', trim($clean_text));
    $total_words = count($words);

    if($total_words == 0) return [$text]; // is empity

    // We calculate the number of words in each part
    $words_per_part = ceil($total_words / $num_parts);

    // Arrays divided into parts
    $chunks = array_chunk($words, $words_per_part);

    // impo
    $result = [];
    foreach($chunks as $chunk) {
        $result[] = implode(' ', $chunk);
    }
    return $result;
}