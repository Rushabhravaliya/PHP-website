<?php
$host = 'sql100.infinityfree.com'; // MySQL hostname from vPanel
$dbname = 'if0_41671330_anime_store'; // REPLACE with your DB name from vPanel
$user = 'if0_41671330';
$pass = 'Rku990Rku'; // vPanel password

try {
    // Connect directly to the database
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


    // Create 'users' table
    $sql_users = "
    CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        fullname VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL UNIQUE,
        password_hash VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $pdo->exec($sql_users);
    echo "Table 'users' created or already exists.<br>";

    // Create 'products' table
    $sql_products = "
    CREATE TABLE IF NOT EXISTS products (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(150) NOT NULL,
        category VARCHAR(50) NOT NULL,
        price DECIMAL(10, 2) NOT NULL,
        image_url VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    $pdo->exec($sql_products);
    echo "Table 'products' created or already exists.<br>";

    // Insert dummy products if empty
    $stmt = $pdo->query("SELECT COUNT(*) FROM products");
    if ($stmt->fetchColumn() == 0) {
        $dummy_products = [
            ['Akatsuki Shell Jacket', 'Outerwear', 24999, 'images/anime_jacket.png'],
            ['Tokyo Street Runners', 'Footwear', 19999, 'images/anime_sneakers.png'],
            ['Shinobi Cargo Pants', 'Bottoms', 14999, 'images/anime_pants.png'],
            ['Shinigami Oversized Tee', 'Tops', 4999, 'images/anime_tee.png'],
            ['Stealth Commuter Pack', 'Accessories', 11999, 'images/anime_bag.png'],
            ['Shadow Graphic Hoodie', 'Outerwear', 2999, 'images/anime_hoodie.png'],
            ['Cyber-Ronin Tech Bomber', 'Outerwear', 35999, 'images/anime_jacket.png'],
            ['Mecha Utility Cargos', 'Bottoms', 16999, 'images/anime_pants.png'],
            ['Neo-Tokyo Heavyweight Tee', 'Tops', 4499, 'images/anime_tee.png'],
            ['Vanguard High-Tops', 'Footwear', 15999, 'images/anime_sneakers.png'],
            ['Tactical Sling Bag V3', 'Accessories', 8999, 'images/anime_bag.png'],
            ['Espada Fleece Pullover', 'Outerwear', 14999, 'images/anime_hoodie.png']
        ];

        $insert_stmt = $pdo->prepare("INSERT INTO products (title, category, price, image_url) VALUES (?, ?, ?, ?)");
        foreach ($dummy_products as $prod) {
            $insert_stmt->execute($prod);
        }
        echo "Dummy products inserted.<br>";
    } else {
        echo "Products already exist, skipping dummy data insertion.<br>";
    }

    echo "<b>Database Setup Complete!</b>";

} catch (PDOException $e) {
    die("DB Setup Error: " . $e->getMessage());
}
?>
