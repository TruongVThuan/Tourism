<?php include 'header.php'; ?>
<?php
// Dữ liệu mẫu cho các món ăn
$foods = [
    // Hải sản
    'ca' => [
        'name' => 'Cá',
        'desc' => 'Các loại cá nổi tiếng ở Bình Định như cá mai, cá mú, cá dìa, cá ngừ đại dương... được chế biến thành nhiều món hấp dẫn như nướng, hấp, kho, chiên.',
        'place' => 'Các nhà hàng hải sản tại TP. Quy Nhơn',
        'price' => '150.000đ - 300.000đ/kg',
        'images' => ['ca1.jpg','ca2.jpg','ca3.jpg','ca4.jpg','ca5.jpg'],
    ],
    'tom' => [
        'name' => 'Tôm',
        'desc' => 'Tôm Bình Định gồm tôm bông, tôm hùm xanh, tôm sú, tôm đất... Thịt chắc, ngọt, chế biến đa dạng.',
        'place' => 'Các nhà hàng hải sản tại TP. Quy Nhơn',
        'price' => '800.000đ - 1.200.000đ/kg',
        'images' => ['tom1.jpg','tom2.jpg','tom3.jpg','tom4.jpg','tom5.jpg'],
    ],
    'oc' => [
        'name' => 'Ốc',
        'desc' => 'Ốc hương, ốc móng tay, ốc len... là những loại ốc ngon, chế biến hấp dẫn tại Bình Định.',
        'place' => 'Các quán ốc tại TP. Quy Nhơn',
        'price' => '50.000đ - 150.000đ/dĩa',
        'images' => ['oc1.jpg','oc2.jpg','oc3.jpg','oc4.jpg','oc5.jpg'],
    ],
    'so' => [
        'name' => 'Sò',
        'desc' => 'Sò huyết, sò mai, sò lông, nghêu... tươi ngon, chế biến nướng, hấp, xào.',
        'place' => 'Các quán hải sản tại TP. Quy Nhơn',
        'price' => '60.000đ - 200.000đ/dĩa',
        'images' => ['so1.jpg','so2.jpg','so3.jpg','so4.jpg','so5.jpg'],
    ],
    'cua' => [
        'name' => 'Cua',
        'desc' => 'Cua thịt, cua gạch, cua huỳnh đế, cua hoàng đế... đặc sản nổi tiếng của vùng biển Bình Định.',
        'place' => 'Các nhà hàng hải sản tại TP. Quy Nhơn',
        'price' => '300.000đ - 2.000.000đ/kg',
        'images' => ['cua1.jpg','cua2.jpg','cua3.jpg','cua4.jpg','cua5.jpg'],
    ],
    'hau' => [
        'name' => 'Hàu',
        'desc' => 'Hàu đá, hàu sữa tươi ngon, bổ dưỡng, chế biến thành nhiều món hấp dẫn.',
        'place' => 'Các quán hải sản ven biển Quy Nhơn',
        'price' => '30.000đ - 80.000đ/dĩa',
        'images' => ['hau1.jpg','hau2.jpg','hau3.jpg','hau4.jpg','hau5.jpg'],
    ],
    'bobien' => [
        'name' => 'Bọ biển',
        'desc' => 'Bọ biển là loại hải sản quý hiếm, thịt thơm ngon, giá trị dinh dưỡng cao.',
        'place' => 'Nhà hàng hải sản cao cấp tại Quy Nhơn',
        'price' => '2.000.000đ - 3.000.000đ/kg',
        'images' => ['bobien1.jpg','bobien2.jpg','bobien3.jpg','bobien4.jpg','bobien5.jpg'],
    ],
    'muc' => [
        'name' => 'Mực',
        'desc' => 'Mực lá, mực ống, mực trứng... tươi ngon, chế biến thành nhiều món hấp dẫn.',
        'place' => 'Các nhà hàng hải sản tại TP. Quy Nhơn',
        'price' => '200.000đ - 400.000đ/kg',
        'images' => ['muc1.jpg','muc2.jpg','muc3.jpg','muc4.jpg','muc5.jpg'],
    ],
    'ghe' => [
        'name' => 'Ghẹ',
        'desc' => 'Ghẹ xanh, ghẹ đỏ... thịt chắc, ngọt, hấp dẫn.',
        'place' => 'Các nhà hàng hải sản tại TP. Quy Nhơn',
        'price' => '250.000đ - 500.000đ/kg',
        'images' => ['ghe1.jpg','ghe2.jpg','ghe3.jpg','ghe4.jpg','ghe5.jpg'],
    ],
    'bachtuoc' => [
        'name' => 'Bạch tuộc',
        'desc' => 'Bạch tuộc tươi ngon, chế biến thành các món nướng, xào, hấp.',
        'place' => 'Các quán hải sản tại TP. Quy Nhơn',
        'price' => '150.000đ - 300.000đ/kg',
        'images' => ['bachtuoc1.jpg','bachtuoc2.jpg','bachtuoc3.jpg','bachtuoc4.jpg','bachtuoc5.jpg'],
    ],
    'nhum' => [
        'name' => 'Nhum biển',
        'desc' => 'Nhum biển (cầu gai) là đặc sản quý, thường được ăn sống với mù tạt hoặc nướng mỡ hành.',
        'place' => 'Các quán hải sản ven biển Quy Nhơn',
        'price' => '50.000đ - 120.000đ/con',
        'images' => ['nhum1.jpg','nhum2.jpg','nhum3.jpg','nhum4.jpg','nhum5.jpg'],
    ],
    'sua' => [
        'name' => 'Sứa',
        'desc' => 'Sứa biển tươi ngon, chế biến thành gỏi, nộm, lẩu.',
        'place' => 'Các quán ăn ven biển Quy Nhơn',
        'price' => '40.000đ - 100.000đ/dĩa',
        'images' => ['sua1.jpg','sua2.jpg','sua3.jpg','sua4.jpg','sua5.jpg'],
    ],
    // Đặc sản địa phương
    'banhitlagai' => [
        'name' => 'Bánh ít lá gai',
        'desc' => 'Bánh ít lá gai là đặc sản truyền thống của Bình Định, làm từ bột nếp, lá gai, nhân đậu xanh, dừa.',
        'place' => 'Các tiệm bánh truyền thống tại TP. Quy Nhơn',
        'price' => '5.000đ - 10.000đ/cái',
        'images' => ['banhitlagai1.jpg','banhitlagai2.jpg','banhitlagai3.jpg','banhitlagai4.jpg','banhitlagai5.jpg'],
    ],
    'banhhoi' => [
        'name' => 'Bánh hỏi',
        'desc' => 'Bánh hỏi là món ăn đặc trưng của Bình Định, thường ăn kèm thịt heo quay và nước mắm.',
        'place' => 'Các quán ăn địa phương tại TP. Quy Nhơn',
        'price' => '30.000đ - 50.000đ/phần',
        'images' => ['banhhoi1.jpg','banhhoi2.jpg','banhhoi3.jpg','banhhoi4.jpg','banhhoi5.jpg'],
    ],
    'nemchohuyen' => [
        'name' => 'Nem chợ huyện',
        'desc' => 'Nem chợ huyện là món ăn nổi tiếng, vị chua ngọt, thơm ngon, ăn kèm rau sống.',
        'place' => 'Các quán nem tại Bình Định',
        'price' => '5.000đ - 10.000đ/cái',
        'images' => ['nemchohuyen1.jpg','nemchohuyen2.jpg','nemchohuyen3.jpg','nemchohuyen4.jpg','nemchohuyen5.jpg'],
    ],
    'ruoubauda' => [
        'name' => 'Rượu Bầu Đá',
        'desc' => 'Rượu Bầu Đá là đặc sản nổi tiếng, hương vị đậm đà, nồng nàn.',
        'place' => 'Các cửa hàng đặc sản tại Bình Định',
        'price' => '60.000đ - 120.000đ/lít',
        'images' => ['ruoubauda1.jpg','ruoubauda2.jpg','ruoubauda3.jpg','ruoubauda4.jpg','ruoubauda5.jpg'],
    ],
    'debotayson' => [
        'name' => 'Dé bò Tây Sơn',
        'desc' => 'Dé bò Tây Sơn là món ăn đặc sản, thịt bò mềm, thơm, chế biến hấp dẫn.',
        'place' => 'Các quán ăn đặc sản tại Tây Sơn, Bình Định',
        'price' => '100.000đ - 200.000đ/phần',
        'images' => ['debotayson1.jpg','debotayson2.jpg','debotayson3.jpg','debotayson4.jpg','debotayson5.jpg'],
    ],
    'tre' => [
        'name' => 'Tré',
        'desc' => 'Tré là món ăn lên men từ thịt heo, da heo, thính, gia vị, ăn kèm rau sống.',
        'place' => 'Các cửa hàng đặc sản tại Bình Định',
        'price' => '20.000đ - 40.000đ/đòn',
        'images' => ['tre1.jpg','tre2.jpg','tre3.jpg','tre4.jpg','tre5.jpg'],
    ],
    // Món ăn đường phố
    'banhxeo' => [
        'name' => 'Bánh xèo',
        'desc' => 'Bánh xèo Bình Định có nhân tôm, thịt, giá đỗ, ăn kèm rau sống và nước mắm.',
        'place' => 'Các quán ăn vỉa hè tại TP. Quy Nhơn',
        'price' => '20.000đ - 30.000đ/cái',
        'images' => ['banhxeo1.jpg','banhxeo2.jpg','banhxeo3.jpg','banhxeo4.jpg','banhxeo5.jpg'],
    ],
    'banhcanh' => [
        'name' => 'Bánh canh',
        'desc' => 'Bánh canh Bình Định nổi tiếng với nước dùng đậm đà, bánh dai mềm.',
        'place' => 'Các quán bánh canh tại TP. Quy Nhơn',
        'price' => '25.000đ - 40.000đ/tô',
        'images' => ['banhcanh1.jpg','banhcanh2.jpg','banhcanh3.jpg','banhcanh4.jpg','banhcanh5.jpg'],
    ],
    'banhbeo' => [
        'name' => 'Bánh bèo',
        'desc' => 'Bánh bèo mềm mịn, ăn kèm tôm chấy, nước mắm chua ngọt.',
        'place' => 'Các quán ăn vặt tại TP. Quy Nhơn',
        'price' => '10.000đ - 20.000đ/dĩa',
        'images' => ['banhbeo1.jpg','banhbeo2.jpg','banhbeo3.jpg','banhbeo4.jpg','banhbeo5.jpg'],
    ],
    'bunchaca' => [
        'name' => 'Bún chả cá',
        'desc' => 'Bún chả cá là món ăn đặc trưng, nước dùng ngọt thanh, chả cá dai ngon.',
        'place' => 'Các quán bún chả cá tại TP. Quy Nhơn',
        'price' => '25.000đ - 40.000đ/tô',
        'images' => ['bunchaca1.jpg','bunchaca2.jpg','bunchaca3.jpg','bunchaca4.jpg','bunchaca5.jpg'],
    ],
    'bunmamnem' => [
        'name' => 'Bún mắm nêm',
        'desc' => 'Bún mắm nêm có vị đậm đà, ăn kèm thịt luộc, rau sống.',
        'place' => 'Các quán ăn địa phương tại TP. Quy Nhơn',
        'price' => '20.000đ - 30.000đ/tô',
        'images' => ['bunmamnem1.jpg','bunmamnem2.jpg','bunmamnem3.jpg','bunmamnem4.jpg','bunmamnem5.jpg'],
    ],
    'bunram' => [
        'name' => 'Bún rạm',
        'desc' => 'Bún rạm là món ăn dân dã, nước dùng từ rạm, vị ngọt tự nhiên.',
        'place' => 'Các quán ăn địa phương tại TP. Quy Nhơn',
        'price' => '20.000đ - 35.000đ/tô',
        'images' => ['bunram1.jpg','bunram2.jpg','bunram3.jpg','bunram4.jpg','bunram5.jpg'],
    ],
];
$id = $_GET['id'] ?? '';
$food = $foods[$id] ?? null;
?>
    <div class="container py-5">
        <?php if($food): ?>
            <h2 class="mb-4 text-center"><?php echo $food['name']; ?></h2>
            <div class="row mb-4">
                <div class="col-md-6">
                    <div id="carouselFood" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner">
                            <?php foreach($food['images'] as $k => $img): ?>
                                <div class="carousel-item<?php if($k==0) echo ' active'; ?>">
                                    <img src="assets/<?php echo $img; ?>" class="d-block w-100 rounded" alt="<?php echo $food['name']; ?>">
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#carouselFood" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon"></span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#carouselFood" data-bs-slide="next">
                            <span class="carousel-control-next-icon"></span>
                        </button>
                    </div>
                </div>
                <div class="col-md-6">
                    <h4>Giới thiệu</h4>
                    <p><?php echo $food['desc']; ?></p>
                    <h5>Địa điểm thưởng thức</h5>
                    <p><?php echo $food['place']; ?></p>
                    <h5>Giá tham khảo</h5>
                    <p><?php echo $food['price']; ?></p>
                    <a href="amthuc.php" class="btn btn-secondary mt-3">Quay lại</a>
                </div>
            </div>
        <?php else: ?>
            <div class="alert alert-danger">Không tìm thấy thông tin món ăn!</div>
            <a href="amthuc.php" class="btn btn-secondary">Quay lại</a>
        <?php endif; ?>
    </div>
<?php include 'footer.php'; ?>