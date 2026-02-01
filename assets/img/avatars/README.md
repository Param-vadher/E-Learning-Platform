# User Profile Pictures

This directory stores user-uploaded profile pictures (avatars).

## Features:
- Automatic upload from user profile page
- Unique filename generation (avatar_userID_timestamp.ext)
- Maximum file size: 2MB
- Supported formats: JPG, PNG, GIF
- Automatic deletion of old avatar when user uploads new one

## Security:
- File type validation
- File size validation
- Unique filenames to prevent overwrites
- Only authenticated users can upload

## Default Avatar:
- `default-avatar.svg` - Default placeholder when no profile picture is uploaded
- Users can see their initial letter in a gradient circle if no picture uploaded

## File Naming Convention:
`avatar_{user_id}_{timestamp}.{extension}`

Example: `avatar_1_1699564800.jpg`
