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
