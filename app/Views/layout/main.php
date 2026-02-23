<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php $title = $this->renderSection('title'); ?>
    <title>
        <?= $title ? 'BaliCoconutArt - ' . $title : 'BaliCoconutArt' ?>
    </title>

    <link rel="icon" type="image/png" href="<?= base_url('favicon.png'); ?>">

    <link href="<?= base_url('css/output.css') ?>" rel="stylesheet">
    
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>

    <style>
       .ts-control { 
            border-radius: 0.5rem !important; 
            padding: 0.5rem 2.5rem 0.5rem 0.75rem !important; 
            border: 1px solid #e5e7eb !important; 
            background-color: #f9fafb !important; 
            min-height: 40px !important; 
            display: flex !important;
            align-items: center !important;
            box-shadow: none !important;

            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%239ca3af'%3e%3cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'/%3e%3c/svg%3e") !important;
            background-position: right 0.75rem center !important;
            background-repeat: no-repeat !important;
            background-size: 1.25em 1.25em !important;
        }

       .dropdown-active .ts-control {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%239ca3af'%3e%3cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M5 15l7-7 7 7'/%3e%3c/svg%3e") !important;
        }
        .ts-control .item {
            font-size: 0.875rem !important;
            font-weight: 600 !important;
            color: #374151 !important;
            padding: 0 !important;
            margin: 0 !important;
            line-height: 1 !important;
        }
        .ts-control > input {
            font-size: 0.875rem !important;
            font-weight: 600 !important;
            padding: 0 !important;
            margin: 0 !important;
            line-height: 1 !important;
        }
        .ts-control.focus { 
            background-color: #ffffff !important; 
            border-color: #8b5cf6 !important; 
            box-shadow: 0 0 0 2px rgba(139, 92, 246, 0.2) !important; 
        }
 
        .ts-dropdown {
            background-color: #ffffff !important; 
            border: 1px solid #e5e7eb !important;
            border-radius: 0.5rem !important; 
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05) !important;
            z-index: 9999 !important;
            margin-top: 4px !important; 
        }
        
        .ts-dropdown .option {
            padding: 0.5rem 0.75rem !important;
            font-size: 0.875rem !important;
            color: #374151 !important;
            cursor: pointer !important;
        }
        
        .ts-dropdown .option.active,
        .ts-dropdown .option:hover {
            background-color: #f3f4f6 !important; 
            color:rgb(104, 76, 169) !important; 
        }
        [x-cloak] { display: none !important; }
    </style>

</head>

<body class="font-secondary">
    <?= $this->renderSection('content') ?>

    <?= $this->renderSection('scripts') ?>
</body>

<script src="<?= base_url('js/bundle.js') ?>"></script>

</html>