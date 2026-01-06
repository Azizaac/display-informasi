<?php
/**
 * Get base path for file URLs
 * This handles different server configurations (Laragon, XAMPP, etc.)
 */
function getBasePath() {
    // Get REQUEST_URI to determine the base path
    if (isset($_SERVER['REQUEST_URI'])) {
        $request_uri = $_SERVER['REQUEST_URI'];
        
        // Remove query string
        $request_uri = strtok($request_uri, '?');
        
        // Get the project folder name from the path
        $path_parts = array_filter(explode('/', trim($request_uri, '/')));
        if (!empty($path_parts)) {
            $project_folder = array_values($path_parts)[0];
            // Only return if it's not a PHP file
            if (!preg_match('/\.php$/', $project_folder)) {
                return '/' . $project_folder;
            }
        }
    }
    
    // Fallback: try from script directory
    if (isset($_SERVER['SCRIPT_NAME'])) {
        $script_name = $_SERVER['SCRIPT_NAME'];
        $script_dir = dirname($script_name);
        
        if ($script_dir !== '/' && $script_dir !== '\\' && $script_dir !== '.' && $script_dir !== '') {
            $path_parts = array_filter(explode('/', trim($script_dir, '/')));
            if (!empty($path_parts)) {
                $project_folder = array_values($path_parts)[0];
                // Only return if it's not a PHP file
                if (!preg_match('/\.php$/', $project_folder)) {
                    return '/' . $project_folder;
                }
            }
        }
    }
    
    // If no project folder found, return empty (root)
    return '';
}

/**
 * Get full URL for uploaded file
 */
function getFileUrl($file_path) {
    if (empty($file_path)) {
        return '';
    }
    
    // If it's already a full URL, return as is
    if (preg_match('/^https?:\/\//', $file_path)) {
        return $file_path;
    }
    
    // Get base path
    $base_path = getBasePath();
    
    // Remove leading slash from file_path if exists
    $file_path = ltrim($file_path, '/');
    
    // Return full path
    $full_path = $base_path . '/' . $file_path;
    
    // Ensure no double slashes
    $full_path = str_replace('//', '/', $full_path);
    
    return $full_path;
}
