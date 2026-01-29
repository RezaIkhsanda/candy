<?php

/**
 * Laravel - Vercel Serverless Bridge
 * 
 * This file serves as a bridge to run Laravel on Vercel's serverless platform.
 */

// Set the working directory to the Laravel root
chdir(__DIR__ . '/..');

// Load the Laravel application
require __DIR__ . '/../public/index.php';
