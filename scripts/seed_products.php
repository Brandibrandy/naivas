<?php
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require __DIR__ . '/../includes/db_connect.php';

$products = [
    ['fresh-food', 'Sweet Bananas 1kg', 'Naturally sweet, ripe bananas.', 180, 'photo-1571771894821-ce9b6c11b08e', 80, false],
    ['fresh-food', 'Juicy Oranges 1kg', 'Fresh oranges selected for juicing and snacking.', 220, 'photo-1542838132-92c53300491e', 65, true],
    ['fresh-food', 'Red Onions 1kg', 'Everyday red onions for home cooking.', 140, 'photo-1518843875459-f738682238a6', 75, false],
    ['fresh-food', 'Fresh Tomatoes 1kg', 'Ripe tomatoes for salads and sauces.', 160, 'photo-1540420773420-3366772f4999', 90, false],
    ['fresh-food', 'Carrots 1kg', 'Crunchy, locally sourced carrots.', 130, 'photo-1542838132-92c53300491e', 70, false],
    ['fresh-food', 'Fresh Spinach Bunch', 'Fresh leafy greens, ready to cook.', 90, 'photo-1518843875459-f738682238a6', 40, false],
    ['fresh-food', 'Farm Fresh Eggs 15 Pack', 'A tray of fresh eggs for everyday meals.', 390, 'photo-1550583724-b2692b85b150', 35, true],
    ['fresh-food', 'Fresh Whole Milk 1L', 'Fresh dairy milk for your home.', 110, 'photo-1550583724-b2692b85b150', 55, false],
    ['fresh-food', 'Sliced White Bread 400g', 'Soft sliced bread, baked fresh.', 75, 'photo-1509440159596-0249088772ff', 60, false],
    ['fresh-food', 'Fresh Beef Mince 500g', 'Versatile minced beef for family meals.', 520, 'photo-1604908176997-125f25cc6f3d', 25, true],

    ['food-cupboard', 'Pishori Rice 2kg', 'Aromatic rice for pilau and everyday meals.', 520, 'photo-1586201375761-83865001e31c', 60, false],
    ['food-cupboard', 'Long Grain Rice 2kg', 'Light, fluffy long-grain rice.', 360, 'photo-1586201375761-83865001e31c', 70, true],
    ['food-cupboard', 'Maize Flour 2kg', 'Finely milled maize flour for ugali.', 190, 'photo-1521483451569-e33803c0330c', 85, false],
    ['food-cupboard', 'Wheat Flour 2kg', 'All-purpose flour for baking and cooking.', 210, 'photo-1521483451569-e33803c0330c', 65, false],
    ['food-cupboard', 'Spaghetti Pasta 500g', 'Durum wheat spaghetti for quick meals.', 145, 'photo-1555507036-ab1f4038808a', 70, false],
    ['food-cupboard', 'Golden Cooking Oil 1L', 'Versatile vegetable oil for daily cooking.', 310, 'photo-1474979266404-7eaacbcd87c5', 50, true],
    ['food-cupboard', 'White Sugar 2kg', 'Granulated sugar for tea, baking and more.', 330, 'photo-1521483451569-e33803c0330c', 75, false],
    ['food-cupboard', 'Rolled Oats 1kg', 'A hearty breakfast option rich in fibre.', 420, 'photo-1521483451569-e33803c0330c', 40, false],
    ['food-cupboard', 'Kenyan Tea Bags 100s', 'A rich, refreshing cup of Kenyan tea.', 380, 'photo-1544787219-7f47ccb76574', 60, true],
    ['food-cupboard', 'Ground Coffee 250g', 'Aromatic ground coffee for your morning brew.', 560, 'photo-1559056199-641a0ac8b55e', 30, false],

    ['baby-kids', 'Gentle Baby Diapers Size 3, 48 Pack', 'Comfortable disposable diapers for little ones.', 1190, 'photo-1519689680058-324335c77eba', 30, true],
    ['baby-kids', 'Baby Wipes 80 Pack', 'Soft wipes for quick, gentle cleanups.', 260, 'photo-1604917877934-07d8d248d396', 45, false],
    ['baby-kids', 'Baby Lotion 400ml', 'Gentle daily moisturising care for delicate skin.', 540, 'photo-1608248543803-ba4f8c70ae0b', 25, false],
    ['baby-kids', 'Baby Bath and Shampoo 500ml', 'A mild head-to-toe wash for bath time.', 490, 'photo-1585421514284-efb74c2b69ba', 28, false],
    ['baby-kids', 'Infant Cereal 450g', 'Smooth cereal made for little appetites.', 680, 'photo-1521483451569-e33803c0330c', 22, true],
    ['baby-kids', 'Baby Feeding Bottle 250ml', 'A practical feeding bottle for everyday use.', 350, 'photo-1591348278863-a8fb3887e2aa', 20, false],
    ['baby-kids', 'Toddler Training Pants 30 Pack', 'Easy-to-wear training pants for toddlers.', 980, 'photo-1519689680058-324335c77eba', 18, false],
    ['baby-kids', 'Soft Baby Blanket', 'A cosy, lightweight blanket for little ones.', 850, 'photo-1591348278863-a8fb3887e2aa', 15, false],

    ['beverage', 'Orange Juice 1L', 'Bright, fruity juice for breakfast and snacks.', 230, 'photo-1551024709-8f23befc6f87', 45, true],
    ['beverage', 'Apple Juice 1L', 'Refreshing apple juice, best served chilled.', 240, 'photo-1551024709-8f23befc6f87', 40, false],
    ['beverage', 'Sparkling Water 1L', 'Crisp sparkling water for any occasion.', 160, 'photo-1603569283847-aa295f0d016a', 55, false],
    ['beverage', 'Still Mineral Water 1.5L', 'Convenient bottled water for home or travel.', 100, 'photo-1603569283847-aa295f0d016a', 80, false],
    ['beverage', 'Cola Soft Drink 2L', 'A chilled, fizzy favourite to share.', 190, 'photo-1544145945-f90425340c7e', 60, true],
    ['beverage', 'Mango Juice 1L', 'Tropical mango flavour for a refreshing break.', 250, 'photo-1551024709-8f23befc6f87', 38, false],
    ['beverage', 'Energy Drink 500ml', 'A chilled energy drink for an active day.', 180, 'photo-1603569283847-aa295f0d016a', 42, true],
    ['beverage', 'Instant Coffee 100g', 'Easy-to-make coffee with a smooth aroma.', 390, 'photo-1559056199-641a0ac8b55e', 35, false],

    ['electronics', 'Smart LED TV 32 Inch', 'Compact smart television for your home.', 24999, 'photo-1593359677879-a4bb92f829d1', 8, true],
    ['electronics', 'Wireless Bluetooth Headphones', 'Comfortable wireless listening for daily use.', 3499, 'photo-1583394838336-acd977736f90', 15, false],
    ['electronics', 'Portable Bluetooth Speaker', 'Portable speaker for music at home or outdoors.', 2999, 'photo-1505740420928-5e560c06d30e', 12, true],
    ['electronics', 'Countertop Blender', 'Kitchen blender for smoothies and sauces.', 4499, 'photo-1556911220-bff31c812dba', 10, false],
    ['electronics', 'Electric Kettle 1.7L', 'Fast-boil kettle with a generous capacity.', 2299, 'photo-1556911220-bff31c812dba', 14, false],
    ['electronics', 'Everyday Laptop 15 Inch', 'A versatile laptop for work, study and home.', 58999, 'photo-1496181133206-80ce9b88a853', 5, true],

    ['homecare', 'Laundry Detergent 2kg', 'Powerful cleaning for everyday laundry.', 490, 'photo-1563453392212-326f5e854473', 45, true],
    ['homecare', 'Dishwashing Liquid 750ml', 'Cuts through grease on dishes and cookware.', 220, 'photo-1585421514284-efb74c2b69ba', 50, false],
    ['homecare', 'Multi-Surface Cleaner 1L', 'For everyday cleaning around the home.', 310, 'photo-1563453392212-326f5e854473', 35, false],
    ['homecare', 'Toilet Tissue 10 Pack', 'Soft, absorbent toilet tissue for the whole family.', 480, 'photo-1563453392212-326f5e854473', 40, true],
    ['homecare', 'Kitchen Sponges 3 Pack', 'Handy sponges for washing dishes and surfaces.', 120, 'photo-1585421514284-efb74c2b69ba', 60, false],
    ['homecare', 'Fabric Softener 1L', 'Leaves laundry soft with a fresh scent.', 350, 'photo-1563453392212-326f5e854473', 28, false],
    ['homecare', 'Disinfectant Cleaner 500ml', 'A practical cleaner for household surfaces.', 270, 'photo-1563453392212-326f5e854473', 32, true],
    ['homecare', 'Heavy-Duty Bin Bags 20 Pack', 'Strong bags for everyday household waste.', 190, 'photo-1585421514284-efb74c2b69ba', 38, false],

    ['health-beauty', 'Nourishing Body Lotion 400ml', 'Daily moisturising care for soft, smooth skin.', 690, 'photo-1608248543803-ba4f8c70ae0b', 30, true],
    ['health-beauty', 'Moisturising Shampoo 400ml', 'A gentle clean for fresh, manageable hair.', 550, 'photo-1585421514284-efb74c2b69ba', 28, false],
    ['health-beauty', 'Fluoride Toothpaste 150ml', 'Everyday toothpaste for a clean, fresh smile.', 240, 'photo-1522335789203-aabd1fc54bc9', 45, false],
    ['health-beauty', 'Daily Sunscreen SPF 50', 'Broad-spectrum sun protection for daily use.', 1150, 'photo-1608248543803-ba4f8c70ae0b', 18, true],
    ['health-beauty', 'Gentle Face Cleanser 200ml', 'A mild daily cleanser for your skincare routine.', 780, 'photo-1556229010-6c3f2c9ca5f8', 22, false],
    ['health-beauty', 'Fresh Deodorant 150ml', 'Everyday freshness in a convenient spray.', 390, 'photo-1592945403244-b3fbafd7f539', 34, false],
    ['health-beauty', 'Floral Eau de Parfum 50ml', 'A floral fragrance for day or evening.', 1890, 'photo-1592945403244-b3fbafd7f539', 12, true],
    ['health-beauty', 'Makeup Palette Set', 'A versatile palette for everyday looks.', 1490, 'photo-1522335789203-aabd1fc54bc9', 16, false],

    ['naivas-liquor', 'Kenyan Lager Beer 500ml', 'A chilled lager for customers of legal drinking age.', 280, 'photo-1608270586620-248524c67de9', 50, false],
    ['naivas-liquor', 'Apple Cider 500ml', 'Crisp apple cider for customers of legal drinking age.', 350, 'photo-1514362545857-3bc16c4c7d1b', 35, true],
    ['naivas-liquor', 'Smooth Red Wine 750ml', 'A balanced red wine for customers of legal drinking age.', 1450, 'photo-1510812431401-41d2bd2722f3', 18, false],
    ['naivas-liquor', 'Crisp White Wine 750ml', 'A light white wine for customers of legal drinking age.', 1390, 'photo-1516594798947-e65505dbb29d', 16, true],
    ['naivas-liquor', 'Blended Whisky 750ml', 'A smooth blended whisky for customers of legal drinking age.', 2850, 'photo-1514362545857-3bc16c4c7d1b', 10, false],
    ['naivas-liquor', 'London Dry Gin 750ml', 'A classic dry gin for customers of legal drinking age.', 2490, 'photo-1514362545857-3bc16c4c7d1b', 12, false],
];

$existingProductImages = [
    'Fresh Fri Cooking Oil 3L' => 'photo-1474979266404-7eaacbcd87c5',
    'Pishori Rice 5kg' => 'photo-1586201375761-83865001e31c',
    'Red Apples 1kg' => 'photo-1568702846914-96b305d2aaeb',
    'Whole Chicken 1.5kg' => 'photo-1604908176997-125f25cc6f3d',
    'Huggies Diapers Jumbo' => 'photo-1519689680058-324335c77eba',
    'Coca Cola 2L' => 'photo-1544145945-f90425340c7e',
    'Sony 32 inch TV' => 'photo-1593359677879-a4bb92f829d1',
    'Sunlight Dishwash Liquid' => 'photo-1563453392212-326f5e854473',
    'Nivea Body Lotion' => 'photo-1608248543803-ba4f8c70ae0b',
    'Tusker Lager 500ml' => 'photo-1608270586620-248524c67de9',
];

$categories = [];
foreach ($pdo->query('SELECT id, slug FROM categories') as $category) {
    $categories[$category['slug']] = (int) $category['id'];
}

$findProduct = $pdo->prepare('SELECT id, image_url FROM products WHERE category_id = ? AND name = ? LIMIT 1');
$insertProduct = $pdo->prepare(
    'INSERT INTO products (category_id, name, description, price, image_url, stock_quantity, is_promo)
    VALUES (?, ?, ?, ?, ?, ?, ?)'
);
$updateProductImage = $pdo->prepare('UPDATE products SET image_url = ? WHERE id = ?');
$makeImageUrl = static function (string $photoId): string {
    return 'https://images.unsplash.com/' . $photoId . '?auto=format&fit=crop&w=640&q=82';
};

$added = 0;
$skipped = 0;
$updatedImages = 0;
$pdo->beginTransaction();

try {
    foreach ($products as $product) {
        [$categorySlug, $name, $description, $price, $photoId, $stock, $isPromo] = $product;
        if (!isset($categories[$categorySlug])) {
            throw new RuntimeException('Missing product category: ' . $categorySlug);
        }

        $categoryId = $categories[$categorySlug];
        $findProduct->execute([$categoryId, $name]);
        $existingProduct = $findProduct->fetch();
        if ($existingProduct) {
            $skipped++;
            continue;
        }

        $insertProduct->execute([
            $categoryId,
            $name,
            $description,
            $price,
            $makeImageUrl($photoId),
            $stock,
            $isPromo ? 1 : 0,
        ]);
        $added++;
    }

    foreach ($existingProductImages as $name => $photoId) {
        $findProductByName = $pdo->prepare('SELECT id, image_url FROM products WHERE name = ? LIMIT 1');
        $findProductByName->execute([$name]);
        $existingProduct = $findProductByName->fetch();
        if (!$existingProduct) {
            continue;
        }

        $currentImage = str_replace('\\', '/', trim((string) $existingProduct['image_url']));
        if (
            $currentImage === ''
            || (
                strpos($currentImage, 'assets/') === 0
                && !is_file(__DIR__ . '/../' . $currentImage)
            )
        ) {
            $updateProductImage->execute([$makeImageUrl($photoId), (int) $existingProduct['id']]);
            $updatedImages++;
        }
    }

    $pdo->commit();
} catch (Throwable $exception) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    throw $exception;
}

echo 'Added ' . $added . ' products; updated ' . $updatedImages . ' existing images; skipped ' . $skipped . ' existing products.' . PHP_EOL;
