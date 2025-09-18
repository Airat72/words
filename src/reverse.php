<?php

function reverseWordPreserveFormat(string $input): string {
    return preg_replace_callback('/[\p{L}\']+([-][\p{L}\']+)*/u', function ($matches) {
        $word = $matches[0];

        
        $parts = preg_split('/([-\'’])/u', $word, -1, PREG_SPLIT_DELIM_CAPTURE);

        foreach ($parts as &$part) {
            if (preg_match('/[\p{L}]/u', $part)) {
                $letters = preg_split('//u', $part, -1, PREG_SPLIT_NO_EMPTY);
                $isUpper = array_map(fn($c) => mb_strtoupper($c, 'UTF-8') === $c && mb_strtolower($c, 'UTF-8') !== $c, $letters);
                $letters = array_reverse($letters);
                foreach ($letters as $i => $c) {
                    $letters[$i] = $isUpper[$i] ? mb_strtoupper($c, 'UTF-8') : mb_strtolower($c, 'UTF-8');
                }
                $part = implode('', $letters);
            }
        }

        return implode('', $parts);
    }, $input);
}