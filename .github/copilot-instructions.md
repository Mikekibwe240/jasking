# Jasking Waste Management System - Copilot Instructions

<!-- Use this file to provide workspace-specific custom instructions to Copilot. For more details, visit https://code.visualstudio.com/docs/copilot/copilot-customization#_use-a-githubcopilotinstructionsmd-file -->

## Project Overview
This is a Laravel-based waste management system with three user roles:
- **Users**: Can report waste and track their reports
- **Collectors**: Can view and manage assigned waste collections
- **Administrators**: Can manage all users, reports, and assign collections

## Technology Stack
- **Backend**: Laravel 12.x with MySQL
- **Frontend**: Blade templates with Tailwind CSS
- **Authentication**: Laravel Breeze
- **Permissions**: Spatie Laravel Permission
- **Real-time**: Pusher for messaging
- **Database**: MySQL

## Key Models and Relationships
- `User` (with roles: admin, collector, user)
- `WasteReport` (belongs to User)
- `Collection` (belongs to WasteReport and User as collector)
- `Message` (between users for communication)

## Coding Standards
- Follow Laravel conventions and best practices
- Use meaningful variable and method names in French for user-facing content
- Implement proper authorization using Spatie Permission
- Use Eloquent relationships and query builders
- Follow RESTful routing conventions
- Use form requests for validation
- Implement proper error handling and user feedback

## Features to Implement
1. **User Dashboard**: Report creation, history view, status tracking
2. **Admin Dashboard**: User management, report oversight, collection assignment
3. **Collector Dashboard**: Assigned collections, status updates, navigation
4. **Messaging System**: Real-time communication between all user types
5. **Geolocation**: Automatic location detection and mapping
6. **Role-based Access Control**: Proper permissions for each user type

## Database Schema Notes
- Users have geolocation fields (latitude, longitude)
- WasteReports include quantity, type, location, and status tracking
- Collections track the full lifecycle from assignment to completion
- Messages support attachments and read status tracking

When implementing features, always consider the user role and apply appropriate permissions.
