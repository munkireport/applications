<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(Applications_model::class, function (Faker\Generator $faker) {
    $apps = [
        ['Google Chrome', '/Applications/Google Chrome.app', 'com.google.Chrome', 'Google LLC', 'mas'],
        ['Firefox', '/Applications/Firefox.app', 'org.mozilla.firefox', 'Mozilla Corporation', 'unknown'],
        ['Slack', '/Applications/Slack.app', 'com.tinyspeck.slackmacgap', 'Slack Technologies', 'mas'],
        ['Zoom', '/Applications/zoom.us.app', 'us.zoom.xos', 'Zoom Video Communications', 'unknown'],
        ['Microsoft Word', '/Applications/Microsoft Word.app', 'com.microsoft.Word', 'Microsoft Corporation', 'mas'],
        ['Microsoft Excel', '/Applications/Microsoft Excel.app', 'com.microsoft.Excel', 'Microsoft Corporation', 'mas'],
        ['Microsoft Outlook', '/Applications/Microsoft Outlook.app', 'com.microsoft.Outlook', 'Microsoft Corporation', 'mas'],
        ['Microsoft Teams', '/Applications/Microsoft Teams.app', 'com.microsoft.teams2', 'Microsoft Corporation', 'mas'],
        ['OneDrive', '/Applications/OneDrive.app', 'com.microsoft.OneDrive', 'Microsoft Corporation', 'mas'],
        ['Visual Studio Code', '/Applications/Visual Studio Code.app', 'com.microsoft.VSCode', 'Microsoft Corporation', 'unknown'],
        ['Spotify', '/Applications/Spotify.app', 'com.spotify.client', 'Spotify', 'mas'],
        ['1Password', '/Applications/1Password.app', 'com.1password.1password', 'AgileBits Inc.', 'mas'],
        ['Okta Verify', '/Applications/Okta Verify.app', 'com.okta.mobile', 'Okta, Inc.', 'unknown'],
        ['Falcon', '/Applications/Falcon.app', 'com.crowdstrike.falcon.App', 'CrowdStrike, Inc.', 'unknown'],
        ['Self Service', '/Applications/Self Service.app', 'com.jamfsoftware.selfservice.mac', 'JAMF Software', 'unknown'],
        ['Managed Software Center', '/Applications/Managed Software Center.app', 'com.googlecode.munki.ManagedSoftwareCenter', 'The Munki Project', 'unknown'],
        ['Adobe Photoshop 2025', '/Applications/Adobe Photoshop 2025/Adobe Photoshop 2025.app', 'com.adobe.Photoshop', 'Adobe Inc.', 'unknown'],
        ['Final Cut Pro', '/Applications/Final Cut Pro.app', 'com.apple.FinalCut', 'Apple Inc.', 'mas'],
        ['Xcode', '/Applications/Xcode.app', 'com.apple.dt.Xcode', 'Apple Inc.', 'mas'],
        ['Safari', '/Applications/Safari.app', 'com.apple.Safari', 'Apple Inc.', 'apple'],
        ['Finder', '/System/Library/CoreServices/Finder.app', 'com.apple.finder', 'Apple Inc.', 'apple'],
        ['Terminal', '/System/Applications/Utilities/Terminal.app', 'com.apple.Terminal', 'Apple Inc.', 'apple'],
        ['System Settings', '/System/Applications/System Settings.app', 'com.apple.systempreferences', 'Apple Inc.', 'apple'],
        ['FileMaker Pro', '/Applications/FileMaker Pro.app', 'com.filemaker.client.pro12', 'Claris International', 'unknown'],
        ['Docker', '/Applications/Docker.app', 'com.docker.docker', 'Docker Inc.', 'unknown'],
        ['iTerm', '/Applications/iTerm.app', 'com.googlecode.iterm2', 'George Nachman', 'unknown'],
        ['BBEdit', '/Applications/BBEdit.app', 'com.barebones.bbedit', 'Bare Bones Software', 'mas'],
        ['Notion', '/Applications/Notion.app', 'notion.id', 'Notion Labs, Inc.', 'mas'],
        ['Figma', '/Applications/Figma.app', 'com.figma.Desktop', 'Figma, Inc.', 'unknown'],
        ['DetectX Swift', '/Applications/DetectX Swift.app', 'com.sqwarq.DetectX-Swift', 'Squareware', 'unknown'],
    ];

    list($name, $path, $bundle, $signer, $source) = $faker->randomElement($apps);
    $version = $faker->numerify('#.#.#');

    return [
        'name' => $name,
        'path' => $path,
        'last_modified' => $faker->dateTimeBetween('-2 years')->format('U'),
        'obtained_from' => $source,
        'runtime_environment' => 'arch_arm64',
        'version' => $version,
        'info' => $name,
        'signed_by' => $signer,
        'has64bit' => 1,
        'bundle_version' => $version,
        'bundle_id' => $bundle,
    ];
});
