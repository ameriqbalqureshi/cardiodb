<?php
// Test if Imagick is installed
header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Imagick Test</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        .success { color: #28a745; font-weight: bold; }
        .error { color: #dc3545; font-weight: bold; }
        .info { background: #f8f9fa; padding: 15px; border-left: 4px solid #007bff; margin: 10px 0; }
        h1 { color: #333; }
    </style>
</head>
<body>
    <h1>Imagick Installation Test</h1>
    
    <?php
    // Check if Imagick extension is loaded
    if (extension_loaded('imagick')) {
        echo '<p class="success">✓ Imagick extension is INSTALLED and loaded!</p>';
        
        // Get version information
        $imagick = new Imagick();
        $version = $imagick->getVersion();
        
        echo '<div class="info">';
        echo '<h3>Version Information:</h3>';
        echo '<p><strong>Imagick Version:</strong> ' . htmlspecialchars($version['versionString']) . '</p>';
        echo '</div>';
        
        // Get supported formats
        echo '<div class="info">';
        echo '<h3>Supported Formats:</h3>';
        $formats = Imagick::queryFormats();
        echo '<p>Total formats supported: ' . count($formats) . '</p>';
        
        // Check for common formats
        $commonFormats = ['JPEG', 'JPG', 'PNG', 'GIF', 'WEBP', 'PDF', 'SVG'];
        echo '<p><strong>Common formats:</strong><br>';
        foreach ($commonFormats as $format) {
            $supported = in_array($format, $formats) ? '✓' : '✗';
            $class = in_array($format, $formats) ? 'success' : 'error';
            echo "<span class='$class'>$supported $format</span> ";
        }
        echo '</p>';
        echo '</div>';
        
        // Try creating a simple image
        echo '<div class="info">';
        echo '<h3>Functionality Test:</h3>';
        try {
            $testImage = new Imagick();
            $testImage->newImage(100, 100, new ImagickPixel('blue'));
            $testImage->setImageFormat('png');
            echo '<p class="success">✓ Can create images successfully</p>';
            $testImage->destroy();
        } catch (Exception $e) {
            echo '<p class="error">✗ Error creating test image: ' . htmlspecialchars($e->getMessage()) . '</p>';
        }
        echo '</div>';
        
    } else {
        echo '<p class="error">✗ Imagick extension is NOT installed!</p>';
        echo '<div class="info">';
        echo '<h3>How to install Imagick:</h3>';
        echo '<p>For most Linux servers with PHP:</p>';
        echo '<pre>sudo apt-get install php-imagick</pre>';
        echo '<p>or</p>';
        echo '<pre>sudo pecl install imagick</pre>';
        echo '<p>Then restart your web server.</p>';
        echo '</div>';
    }
    
    // Show all loaded extensions for reference
    echo '<div class="info">';
    echo '<h3>All Loaded PHP Extensions:</h3>';
    $extensions = get_loaded_extensions();
    sort($extensions);
    echo '<p style="font-size: 12px;">' . implode(', ', $extensions) . '</p>';
    echo '</div>';
    ?>
    
    <p style="margin-top: 30px; color: #666; font-size: 14px;">
        <strong>Note:</strong> Delete this file after testing for security reasons.
    </p>
</body>
</html>
