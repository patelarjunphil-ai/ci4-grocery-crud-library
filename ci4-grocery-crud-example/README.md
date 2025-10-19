# CodeIgniter 4 Grocery CRUD Example

This repository provides a complete and working example of how to integrate Grocery CRUD v2 with a CodeIgniter 4 project. It's designed to be a learning resource for beginners who want to build admin panels quickly.

**Note:** This project does not include the Grocery CRUD assets (CSS, JS, etc.). You will need to download them manually from the [official Grocery CRUD website](https://www.grocerycrud.com/docs/download) and place them in your `public/assets` directory.

## Overview of Grocery CRUD

Grocery CRUD is a powerful library that allows you to create a full-featured CRUD (Create, Read, Update, Delete) interface for your database tables with just a few lines of code. It's highly customizable and comes with a rich set of features, including theming, validation, and callbacks.

## Setup and Installation

### Step 1: Composer Installation

First, you need to create a new CodeIgniter 4 project. You can do this using Composer:

```bash
composer create-project codeigniter4/appstarter ci4-grocery-crud-example
```

Next, you'll need to install the Grocery CRUD library. This example uses a manual installation, as a Composer package is not available for the community edition. The necessary PHP files have been included in this repository.

### Step 2: Database Migration

To create the `products` and `categories` tables, you'll need to run the database migrations. First, configure your database credentials in the `.env` file at the root of your project. Then, run the following command from your project's root directory:

```bash
php spark migrate
```

This will execute the migrations and create the tables with some seed data.

### Step 3: ExamplesController.php

The `ExamplesController.php` file contains several examples of how to use Grocery CRUD. Here's the full code with comments:

```php
<?php

namespace App\Controllers;

use App\Libraries\GroceryCrud;
use App\Models\CustomGroceryCrudModel;

class ExamplesController extends BaseController
{
    public function index()
    {
        return view('examples_view');
    }

    public function products_management()
    {
        $crud = new GroceryCrud();

        $crud->setTable('products');
        $crud->setSubject('Product', 'Products');

        $output = $crud->render();

        return $this->_exampleOutput($output);
    }

    public function products_full()
    {
        $crud = new GroceryCrud();

        $crud->setTable('products');
        $crud->setSubject('Product', 'Products');

        // Set the relation to the categories table
        $crud->setRelation('id_category', 'categories', 'name');

        // Customize the display names for the columns
        $crud->displayAs([
            'id_category' => 'Category',
            'is_available' => 'Available'
        ]);

        // Set the required fields
        $crud->requiredFields(['name', 'quantity', 'price', 'id_category']);

        // Add a callback to update the 'last_updated' field before updating
        $crud->callbackBeforeUpdate(function ($stateParameters) {
            $stateParameters->data['last_updated'] = date('Y-m-d H:i:s');
            return $stateParameters;
        });

        // Add a callback to format the price column
        $crud->callbackColumn('price', function ($value, $row) {
            return '$' . number_format($value, 2);
        });

        // Add a where clause to only show available products
        $crud->where('is_available', 1);

        $output = $crud->render();

        return $this->_exampleOutput($output);
    }

    public function custom_model()
    {
        $crud = new GroceryCrud();

        $crud->setModel(new CustomGroceryCrudModel());
        $crud->setTable('products');
        $crud->setSubject('Product', 'Products');

        $output = $crud->render();

        return $this->_exampleOutput($output);
    }

    private function _exampleOutput($output = null)
    {
        return view('examples_view', (array) $output);
    }
}
```

### Step 4: The View File

The view file `examples_view.php` is responsible for rendering the Grocery CRUD output. It's a simple file that includes a navigation menu and the necessary CSS and JavaScript files. Here's the full code:

```php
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
```

### Step 5: Setting Up the Routes

To make the example pages accessible, you need to add routes to the `app/Config/Routes.php` file. Here are the routes you need to add:

```php
$routes->get('examples', 'ExamplesController::index');
$routes->get('examples/products_management', 'ExamplesController::products_management');
$routes->get('examples/products_full', 'ExamplesController::products_full');
$routes->get('examples/custom_model', 'ExamplesController::custom_model');

$routes->match(['get', 'post'], 'examples/products_management/(:any)', 'ExamplesController::products_management/$1');
$routes->match(['get', 'post'], 'examples/products_full/(:any)', 'ExamplesController::products_full/$1');
$routes->match(['get', 'post'], 'examples/custom_model/(:any)', 'ExamplesController::custom_model/$1');
```

## Running the Application

To run the application, you can use CodeIgniter's built-in server. From your project's root directory, run the following command:

```bash
php spark serve
```

This will start the development server, and you can access the examples page at `http://localhost:8080/examples`.
