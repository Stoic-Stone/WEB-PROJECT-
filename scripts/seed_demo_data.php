<?php
require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../core/Model.php';
require_once __DIR__ . '/../src/Models/Product.php';
require_once __DIR__ . '/../src/Models/SaleManager.php';

use Models\Product;
use Models\SaleManager;

try {
    $productModel = new Product();
    $saleManager = new SaleManager();

    echo "Seeding additional products...\n";
    $productModel->create([
        'name' => 'Clavier RGB',
        'description' => 'Mécanique Blue Switch',
        'purchase_price' => 45.00,
        'selling_price' => 89.99,
        'category_id' => 1,
        'supplier_id' => 1,
        'stock_quantity' => 15,
        'alert_threshold' => 5
    ]);
    $productModel->create([
        'name' => 'Écran 24p',
        'description' => '144Hz IPS',
        'purchase_price' => 120.00,
        'selling_price' => 199.00,
        'category_id' => 1,
        'supplier_id' => 1,
        'stock_quantity' => 8,
        'alert_threshold' => 3
    ]);

    $products = $productModel->getAll();
    $admin_id = 1; // Default admin

    echo "Seeding sales data...\n";
    
    // Some sales for today
    for ($i = 0; $i < 3; $i++) {
        $p = $products[array_rand($products)];
        $saleManager->recordSale($admin_id, [
            ['product_id' => $p['id'], 'quantity' => 1, 'unit_price' => $p['selling_price']]
        ], $p['selling_price']);
    }

    // Manual insert for historical data (since recordSale uses CURRENT_TIMESTAMP)
    $db = \Core\Database::getInstance()->getConnection();
    
    $historical_dates = [
        date('Y-m-d H:i:s', strtotime('-1 day')),
        date('Y-m-d H:i:s', strtotime('-2 days')),
        date('Y-m-d H:i:s', strtotime('-15 days')),
    ];

    foreach ($historical_dates as $date) {
        $p = $products[array_rand($products)];
        echo "Inserting historical sale for date: $date\n";
        $stmt = $db->prepare("INSERT INTO sales (seller_id, total_price, created_at) VALUES (:sid, :tp, :cat)");
        $stmt->execute([
            'sid' => $admin_id,
            'tp' => $p['selling_price'],
            'cat' => $date
        ]);
        $sale_id = $db->lastInsertId();
        
        $stmt = $db->prepare("INSERT INTO sale_items (sale_id, product_id, quantity, unit_price) VALUES (:sid, :pid, :qty, :up)");
        $stmt->execute([
            'sid' => $sale_id,
            'pid' => $p['id'],
            'qty' => 1,
            'up' => $p['selling_price']
        ]);
    }

    echo "Seeding complete successfully!\n";
} catch (Exception $e) {
    echo "Error seeding data: " . $e->getMessage() . "\n";
    echo $e->getTraceAsString() . "\n";
}
