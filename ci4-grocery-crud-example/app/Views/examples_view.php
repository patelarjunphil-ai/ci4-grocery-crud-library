<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grocery CRUD Examples</title>
    <?php if (isset($css_files)): ?>
        <?php foreach($css_files as $file): ?>
            <link type="text/css" rel="stylesheet" href="<?php echo $file; ?>" />
        <?php endforeach; ?>
    <?php endif; ?>
</head>
<body>
    <div style="padding: 10px">
        <a href='<?php echo site_url('examples/products_management')?>'>Products Management</a> |
        <a href='<?php echo site_url('examples/products_full')?>'>Products Full Example</a> |
        <a href='<?php echo site_url('examples/custom_model')?>'>Custom Model</a>
    </div>

    <div style="padding: 10px">
        <?php if (isset($output)): ?>
            <?php echo $output; ?>
        <?php else: ?>
            <h2>Welcome to the Grocery CRUD Examples page</h2>
            <p>Please select an example from the menu above.</p>
        <?php endif; ?>
    </div>

    <?php if (isset($js_files)): ?>
        <?php foreach($js_files as $file): ?>
            <script src="<?php echo $file; ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>
</body>
</html>
