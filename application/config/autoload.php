<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$autoload['packages'] = array();

$autoload['libraries'] = array('database', 'email', 'session', 'form_validation');

$autoload['drivers'] = array();

$autoload['helper'] = array('url', 'file', 'security', 'web', 'url_helper', 'form', 'download');

$autoload['config'] = array();

$autoload['language'] = array();

$autoload['model'] = array('Home_model' => 'home', 'Supplier_model' => 'supplier', 'Expense_model' => 'expense', 'Product_model' => 'product', 'Project_model' => 'project', 'Labor_model' => 'labor');