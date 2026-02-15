<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php $title = $this->renderSection('title'); ?>
    <title>
        <?= $title ? 'TapKasir - ' . $title : 'TapKasir' ?>
    </title>

    <link rel="icon" type="image/png" href="<?= base_url('favicon.png'); ?>">

    <link href="<?= base_url('css/output.css') ?>" rel="stylesheet">
    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>

</head>

<body class="font-secondary">
    <?= $this->renderSection('content') ?>

    <?= $this->renderSection('scripts') ?>
</body>
<script src="<?= base_url('js/bundle.js') ?>"></script>

</html>