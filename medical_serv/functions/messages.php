<?php

function showErrorMessage($message)
{
    if (!empty($message)) {
        echo '
        <div class="alert alert-danger">
            ' . htmlspecialchars($message) . '
        </div>';
    }
}

function showSuccessMessage($message)
{
    if (!empty($message)) {
        echo '
        <div class="alert alert-success">
            ' . htmlspecialchars($message) . '
        </div>';
    }
}

?>