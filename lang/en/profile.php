<?php

return [
    'meta' => [
        'title' => 'Profile Settings — LaporHAM',
    ],

    'header' => [
        'back_home' => 'Back to Home',
        'badge' => 'Account Settings',
        'title' => 'Profile & Account Security',
        'subtitle' => 'Update your contact details, change your password, or manage account deletion.',
    ],

    'summary' => [
        'role_admin' => 'HR Verifier (Admin)',
        'role_citizen' => 'Citizen Reporter',
        'member_since' => 'Member since :date',
        'security_title' => 'Active Session Security',
        'security_body' => 'Rotate your password regularly and keep your device protected when accessing the portal.',
    ],

    'info' => [
        'title' => 'Profile Information',
        'subtitle' => 'Update your full name, email address, and active phone number.',
        'name_label' => 'Full Name',
        'email_label' => 'Email Address',
        'phone_label' => 'Phone Number',
        'phone_placeholder' => 'Example: 081234567890',
        'submit' => 'Save Profile Changes',
    ],

    'password' => [
        'title' => 'Update Password',
        'subtitle' => 'Use at least 8 characters with uppercase, lowercase, and numbers to keep your account secure.',
        'current_label' => 'Current Password',
        'current_placeholder' => 'Enter your current password',
        'new_label' => 'New Password',
        'new_placeholder' => 'At least 8 characters',
        'confirm_label' => 'Confirm New Password',
        'confirm_placeholder' => 'Re-enter your new password',
        'show_current' => 'Show current password',
        'hide_current' => 'Hide current password',
        'show_new' => 'Show new password',
        'hide_new' => 'Hide new password',
        'show_confirm' => 'Show new password confirmation',
        'hide_confirm' => 'Hide new password confirmation',
        'submit' => 'Update Password',
    ],

    'danger' => [
        'title' => 'Danger Zone — Delete Account',
        'subtitle' => 'Deleting your account permanently removes your profile data and report history. This action cannot be undone.',
        'password_label' => 'Confirm Password to Delete Account',
        'password_placeholder' => 'Enter your password to confirm',
        'show_password' => 'Show account deletion confirmation password',
        'hide_password' => 'Hide account deletion confirmation password',
        'confirm_checkbox' => 'I understand that deleting my account and all associated reports is permanent.',
        'submit' => 'Permanently Delete Account',
    ],

    'messages' => [
        'updated' => 'Your profile information has been updated.',
        'password_updated' => 'Your account password has been updated.',
        'deleted' => 'Your account has been permanently deleted.',
    ],
];