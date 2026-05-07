<?php
// Generate a simple favicon dynamically
header('Content-Type: image/vnd.microsoft.icon');
header('Cache-Control: public, max-age=86400'); // Cache for 1 day

// Create a 16x16 pixel image
$image = imagecreate(16, 16);

// Define colors
$background = imagecolorallocate($image, 26, 82, 126); // Blue background
$foreground = imagecolorallocate($image, 255, 255, 255); // White foreground

// Fill background
imagefill($image, 0, 0, $background);

// Draw a simple tools shape (hammer and wrench)
imageline($image, 2, 2, 13, 13, $foreground);  // Diagonal handle
imageline($image, 13, 13, 15, 11, $foreground);  // Wrench part
imageline($image, 15, 11, 13, 9, $foreground);   // Wrench part
imageline($image, 13, 9, 11, 11, $foreground);   // Wrench part
imageline($image, 11, 11, 13, 13, $foreground);  // Close wrench

// Output as PNG (browsers accept this for favicons too)
imagepng($image);

// Free up memory
imagedestroy($image);
?>