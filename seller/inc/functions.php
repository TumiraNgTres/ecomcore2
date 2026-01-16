<?php
// Clean input
function clean($string) {
   $string = str_replace(' ', '-', $string); // Replaces all spaces with hyphens.
   return preg_replace('/[^A-Za-z0-9\-]/', '', $string); // Removes special chars.
}

// Format date
function formatDate($date) {
    return date('M d, Y', strtotime($date));
}

// Generate unique ID
function generateUniqueId() {
    return time() . rand(1000, 9999);
}
