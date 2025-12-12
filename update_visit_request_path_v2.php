<?php
// Script to update the getClientVisitRequestDetails method in ClientController.php
// Adding support for visit_request directory paths

$file_path = 'app/Http/Controllers/ClientController.php';
$content = file_get_contents($file_path);

// Define the exact pattern to find and replace
$pattern = "} else if (strpos(\$visitRequest->valid_id_path, 'application/') === 0) {\n                        // Handle new application directory paths\n                        \$visitRequest->valid_id_path = asset('storage/' . \$visitRequest->valid_id_path);\n                    } else {";

$replacement = "} else if (strpos(\$visitRequest->valid_id_path, 'visit_request/') === 0) {\n                        // Handle visit_request directory paths\n                        \$visitRequest->valid_id_path = asset('storage/' . \$visitRequest->valid_id_path);\n                    } else if (strpos(\$visitRequest->valid_id_path, 'application/') === 0) {\n                        // Handle new application directory paths\n                        \$visitRequest->valid_id_path = asset('storage/' . \$visitRequest->valid_id_path);\n                    } else {";

// Perform the replacement
$new_content = str_replace($pattern, $replacement, $content);

// Write the updated content back to the file
file_put_contents($file_path, $new_content);

echo "Updated ClientController.php to handle visit_request directory paths.\n";
?>