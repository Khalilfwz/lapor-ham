<?php

return [
    'common' => [
        'reporter_name' => 'Demo Citizen',
        'badge_short' => 'Portfolio Demo Mode',
        'nav_role' => 'Demo Session',
        'demo_disclaimer_title' => 'Portfolio demo mode',
        'demo_disclaimer_body' => 'This session runs statelessly inside an encrypted cookie with zero database or disk writes. New registration, password reset, profile editing, and the admin panel are disabled. Do not enter real ID numbers, phone numbers, or actual reports.',
    ],

    'login' => [
        'meta_title' => 'Demo Citizen Sign In — LaporHAM',
        'badge' => 'Controlled Interactive Preview',
        'panel_title' => 'Explore the LaporHAM Citizen Flow',
        'panel_subtitle' => 'Sign in with one click as a Demo Citizen to browse tickets, inspect tracking details, and submit simulated reports without storing real data.',
        'assurance_1' => 'Demo sessions last 30 minutes and live only in an encrypted browser cookie.',
        'assurance_2' => 'Zero writes to database tables and zero file uploads saved to disk.',
        'assurance_3' => 'Simulated ticket codes use the SIM prefix and sensitive inputs are always masked.',
        'heading' => 'Sign In as Demo Citizen',
        'subtitle' => 'No email or password required. Start a one-click simulated session to explore the reporting workflow.',
        'submit' => 'Sign In as Demo Citizen',
        'reset_disabled' => 'Password reset is disabled during portfolio demo mode.',
        'register_disabled' => 'New account registration is disabled during portfolio demo mode.',
    ],

    'index' => [
        'notice_title' => 'Isolated Simulation Sandbox',
        'notice_body' => 'Displays 3 static sample reports plus up to :max recent simulated reports saved in your session cookie (auto-expires after 30 minutes).',
        'seed_tag' => 'Sample',
        'custom_tag' => 'Your Simulation',
    ],

    'create' => [
        'meta_title' => 'Submit Simulated Report — LaporHAM',
        'badge' => 'Cookie Simulation (Zero DB)',
        'title' => 'Submit a Simulated Report',
        'subtitle' => 'Test the reporting flow safely. Entries are kept temporarily in an encrypted browser cookie (up to :max latest reports, FIFO) and never written to a database.',
        'warning_line' => 'Warning: Do not enter real national IDs, phone numbers, or actual incident details. Use fictional preview data only.',
        'encryption_badge' => 'Masked before storing in cookie',
        'nik_placeholder' => 'Fictional example: 3171000000001234',
        'phone_placeholder' => 'Fictional example: 081200001234',
        'byte_hint' => 'Limit :max UTF-8 bytes (emoji uses 4 bytes).',
        'byte_counter' => ':used / :max B',
        'evidence_default' => 'Formats: JPG, JPEG, PNG, or PDF (Max 2 MB) — Simulation only: files are never uploaded or saved to the server.',
        'submit_button' => 'Save Simulated Report',
        'guide_title' => 'Demo Mode Safeguards',
        'guide_cookie_title' => 'Cookie Storage (FIFO)',
        'guide_cookie_body' => 'Up to :max latest simulated reports are stored in your session cookie. When full, the oldest simulated report is rotated out.',
        'guide_upload_title' => 'Simulated Attachment Only',
        'guide_upload_body' => 'File type and size are still validated, but actual files and original filenames are never written to disk or stored in the cookie.',
        'guide_privacy_title' => 'Sensitive Fields Masked',
        'guide_privacy_body' => 'ID and phone numbers are masked before entering the cookie so no raw personal identifiers are ever persisted.',
    ],

    'show' => [
        'seed_badge' => 'Static Sample Report',
        'custom_badge' => 'Your Session Simulation',
        'identity_subtitle' => 'Masked Simulated Data',
        'identity_badge' => 'Demo',
        'identity_note' => 'In demo mode, ID and phone numbers are masked before being stored in your session cookie. No real citizen data is sent to a database.',
        'evidence_badge' => 'Simulated',
        'evidence_simulated_label' => 'Simulated attachment (:ext)',
        'evidence_verified_note' => 'No physical file is uploaded to the server. Downloading returns a plain-text simulation placeholder.',
        'evidence_download' => 'Download Simulation Placeholder',
    ],

    'seeds' => [
        'system_received' => 'Simulated report received by the system.',
        'seed_1_title' => 'Restricted Press Access at a Public Civic Forum',
        'seed_1_location' => 'Menteng District, Central Jakarta',
        'seed_1_description' => 'Portfolio sample data: a simulated report describing restricted citizen-journalist access while documenting an open public forum.',
        'seed_1_review' => 'Initial check complete. The simulated review team is assessing the chronology and attachment marker.',
        'seed_2_title' => 'Unequal Access to Essential Public Administration',
        'seed_2_location' => 'Coblong District, Bandung City',
        'seed_2_description' => 'Portfolio sample data: a simulated report highlighting barriers to essential public services for vulnerable residents lacking clear guidance.',
        'seed_2_review' => 'Escalated within the simulated mediation workflow to review service accessibility standards.',
        'seed_2_resolved' => 'Simulated follow-up complete: procedural accessibility recommendations have been logged.',
        'seed_3_title' => 'Drainage Waste Impact on Neighborhood Water Quality',
        'seed_3_location' => 'Sukolilo District, Surabaya City',
        'seed_3_description' => 'Portfolio sample data: a simulated report regarding suspected wastewater runoff near residential streets and a request for environmental testing.',
        'seed_3_review' => 'Queued for further simulated review.',
    ],

    'evidence_download' => [
        'body' => "LAPORHAM — SIMULATED ATTACHMENT PLACEHOLDER\nTicket: :ticket\nValidated File Type: :ext\n\nThis document is generated dynamically in memory for portfolio demo mode.\nNo physical file was uploaded, written to server disk, or stored in a database.\n",
    ],

    'validation' => [
        'max_bytes' => 'Text length must not exceed :max UTF-8 bytes.',
    ],

    'messages' => [
        'login_success' => 'You are signed in as Demo Citizen. The session stays active for 30 minutes in an encrypted cookie.',
        'logout_success' => 'Demo session ended and temporary simulated entries were cleared.',
        'login_required' => 'Please sign in as Demo Citizen first to access the simulation sandbox.',
        'session_expired' => 'Your 30-minute demo session has expired. Please sign in again to continue previewing.',
        'created' => 'Simulated report recorded with ticket code :ticket.',
    ],
];