<?php
  // Get the requested path from the URL
  $request_uri = explode('?', $_SERVER['REQUEST_URI'], 2)[0];

  // Simple router
  switch ($request_uri) {
      case '/':
          require 'index.html';
          break;
      case '/about':
      case '/about.html':
          require 'about.html';
          break;
      case '/contact':
      case '/contact.html':
          require 'contact.html';
          break;
      case '/projects':
      case '/projects.html':
          require 'projects.html';
          break;
      // Serve other assets like CSS, JS, images directly
      default:
          $path = ltrim($request_uri, '/');
          if (file_exists($path) && is_file($path)) {
              // Determine the correct Content-Type
              $mime_type = mime_content_type($path);
              header("Content-Type: {$mime_type}");
              readfile($path);
              exit;
          }
          // If the file doesn't exist, show a 404 page (or redirect to home)
          http_response_code(404);
          echo '404 Not Found';
          break;
  }
?>