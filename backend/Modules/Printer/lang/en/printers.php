<?php

return [
    "printers" => "Printers",
    "printer" => "Printer",

    "table" => [
        "name" => "Name",
        "connection_type" => "Connection Type",
    ],

    "form" => [
        "cards" => [
            "printer_information" => "Printer Information",
            "connection_options" => "Connection Options",
        ],
        "no_configuration_available" => 'No configuration available for the selected type'
    ],

    "filters" => [
        "connection_type" => "Connection Type",
    ],

    "printer_connection_types_description" => [
        "tcp" => "Thermal printer connected via network socket (recommended for kitchens)",
        "spooler" => "Printer connected via OS driver (Windows/macOS/Linux)",
        "usb_raw" => "Direct USB connection without OS driver (advanced use only)"
    ]
];
