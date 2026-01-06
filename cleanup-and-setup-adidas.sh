#!/bin/bash

echo "========================================"
echo "KANIKI Event Management System"
echo "Client Cleanup and Adidas Setup"
echo "========================================"
echo ""
echo "This script will:"
echo "1. Delete all existing client accounts"
echo "2. Delete all events and participants"
echo "3. Create a new Adidas client account"
echo ""
echo "WARNING: This action cannot be undone!"
echo "The superadmin account will be preserved."
echo ""
read -p "Are you sure you want to continue? (yes/no): " confirm

if [ "$confirm" != "yes" ]; then
    echo ""
    echo "Operation cancelled."
    exit 0
fi

echo ""
echo "Starting cleanup process..."
echo ""

# Step 1: Clean up existing clients
echo "Step 1: Cleaning up existing clients..."
php artisan db:seed --class=CleanupClientsSeeder

if [ $? -ne 0 ]; then
    echo ""
    echo "ERROR: Cleanup failed!"
    exit 1
fi

echo ""
echo "Step 2: Creating Adidas client account..."
php artisan db:seed --class=AdidasClientSeeder

if [ $? -ne 0 ]; then
    echo ""
    echo "ERROR: Adidas client creation failed!"
    exit 1
fi

echo ""
echo "========================================"
echo "Setup completed successfully!"
echo "========================================"
echo ""
echo "You can now login with:"
echo "  Email: adidas@eventmanagement.com"
echo "  Password: password"
echo ""
echo "IMPORTANT: Change the password after first login!"
echo ""

