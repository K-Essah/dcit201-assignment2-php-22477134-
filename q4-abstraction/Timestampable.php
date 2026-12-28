<?php

//Kwabena Apea Essah - 22477134
//Q4

declare(strict_types=1);

trait Timestampable {
    public function stamp(string $date): string {
        return "Generated on " . $date;
    }
}