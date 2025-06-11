<?php include 'header.php';
$id = $_GET['id'] ?? '';
$places = [
    'kyco' => [
        'name' => 'Bãi biển Kỳ Co',
        'desc' => 'Bãi biển Kỳ Co nổi tiếng với vẻ đẹp hoang sơ, bãi cát trắng mịn và làn nước trong xanh như ngọc. Bao quanh là những dãy núi đá tự nhiên tạo nên khung cảnh vừa hùng vĩ vừa thơ mộng. Kỳ Co mang đến cảm giác yên bình, trong lành, rất thích hợp cho những ai muốn tìm về với thiên nhiên và tận hưởng sự thư giãn tuyệt đối. Du khách đến đây có thể trải nghiệm các hoạt động thú vị như tắm biển, lặn ngắm san hô, đi cano hoặc khám phá các hang động ven biển. Sự kết hợp giữa núi, biển và nắng vàng tạo nên một bức tranh thiên nhiên tuyệt đẹp, khiến Kỳ Co trở thành điểm đến không thể bỏ qua khi đến với vùng đất Bình Định.',
        'address' => 'Xã Nhơn Lý, TP. Quy Nhơn',
        'time' => '7h00 - 17h00 hằng ngày',
        'distance' => '25km về hướng Đông Bắc',
        'assets' => ['kyco1.jpg','kyco2.jpg','kyco3.jpg','kyco4.jpg','kyco5.jpg']
    ],
    'eogio' => [
        'name' => 'Eo Gió',
        'desc' => 'Eo Gió là một trong những địa danh nổi bật và hấp dẫn nhất tại Bình Định, nổi tiếng với cảnh quan thiên nhiên kỳ vĩ và hoang sơ. Nơi đây gây ấn tượng với dãy núi đá uốn lượn ôm lấy bờ biển xanh trong, tạo thành một eo biển tuyệt đẹp, là điểm check-in lý tưởng cho du khách. Gió thổi quanh năm, mang đến cảm giác mát mẻ, dễ chịu. Con đường đi bộ ven núi được lát đá và lan can gỗ đỏ uốn cong theo triền đồi là điểm nhấn độc đáo, đưa du khách hòa mình vào thiên nhiên. Eo Gió còn là nơi lý tưởng để ngắm hoàng hôn và bình minh, chụp ảnh, leo núi, và tận hưởng không gian yên bình của biển trời miền Trung.',
        'address' => 'Xã Nhơn Lý, TP. Quy Nhơn',
        'time' => '6h00 - 18h00 hằng ngày',
        'distance' => '20 km về hướng Đông Bắc',
        'assets' => ['eogio1.jpg','eogio2.jpg','eogio3.jpg','eogio4.jpg','eogio5.jpg']
    ],
    'quyhoa' => [
        'name' => 'Bãi biển Quy Hòa',
        'desc' => 'Bãi biển Quy Hòa là một khoảnh khắc bình yên giữa lòng thành phố Quy Nhơn. Nép mình bên quốc lộ 1D, nơi đây nằm trong thung lũng uốn mình hình lưỡi liềm, với cát trắng mịn, nước biển trong vắt và hàng dương xanh rì rào trong gió. Khung cảnh thanh bình khiến du khách như lạc vào một “thế giới khác”, nơi có thể tắm biển thỏa thích bởi sóng êm và nước không quá sâu. Không chỉ thế, bãi biển còn gắn liền với nét văn hóa địa phương qua hình ảnh thuyền cá neo đậu, làng phong cổ kính cùng vườn tượng và mộ thi sĩ Hàn Mặc Tử nearby. Quy Hòa thích hợp để thư giãn, check-in, và thưởng thức khoảnh khắc bình minh hay hoàng hôn nên thơ.',
        'address' => 'Xã Nhơn Lý, TP. Quy Nhơn',
        'time' => '7:00 - 18:00 hằng ngày',
        'distance' => '10 km về hướng Nam',
        'assets' => ['bienquyhoa1.jpg','bienquyhoa2.jpg','bienquyhoa3.jpg','bienquyhoa4.jpg','bienquyhoa5.jpg']
    ],
    'ghenhrang' => [
        'name' => 'Ghềnh Ráng Tiên Sa',
        'desc' => 'Ghềnh Ráng - Tiên Sa là một thắng cảnh thiên nhiên nổi bật của Quy Nhơn, được ví như bức tranh thủy mặc giữa thành phố biển. Nơi đây nổi bật bởi những ghềnh đá nhấp nhô, bãi “đá trứng” tròn nhẵn, bãi Hoàng Hậu - từng là nơi nghỉ mát của hoàng gia, cùng Dốc Mộng Cầm - con đường thơ dẫn vào mộ thi sĩ Hàn Mặc Tử. Từ các mỏm đá, du khách có thể phóng tầm mắt bao quát vịnh Quy Nhơn và bán đảo Phương Mai, tận hưởng không gian yên bình, sóng vỗ rì rào. Ghềnh Ráng - Tiên Sa còn ẩn chứa nhiều truyền thuyết, tăng giá trị văn hóa, làm nên điểm đến hấp dẫn cho những ai yêu thiên nhiên và nghệ thuật.',
        'address' => '6 Ngô Gia Tự, phường Ghềnh Ráng, TP. Quy Nhơn',
        'time' => '2-3 giờ',
        'distance' => '3km về hướng Nam',
        'assets' => ['ghenhrang1.jpg','ghenhrang2.jpg','ghenhrang3.jpg','ghenhrang4.jpg','ghenhrang5.jpg']
    ],
    'baotangquangtrung' => [
        'name' => 'Bảo Tàng Quang Trung',
        'desc' => 'Bảo tàng Quang Trung nằm trên mảnh đất quê hương của ba anh em Tây Sơn tại Khối 1, thị trấn Phú Phong, Tây Sơn, Bình Định. Được khởi công xây dựng vào năm 1977 và khánh thành năm 1979 trên nền đình làng Kiên Mỹ cổ, bảo tàng ghi dấu hành trình lịch sử hào hùng của phong trào Tây Sơn - đặc biệt là của Hoàng đế Quang Trung (Nguyễn Huệ). Quần thể di tích bao gồm 9 phòng trưng bày hiện vật, Điện thờ Tây Sơn tam kiệt, cây me, giếng nước cổ và quảng trường trung tâm với tượng đài Quang Trung oai phong. Đây là không gian trang nghiêm nhưng mở, kết hợp hài hòa giữa kiến trúc cổ truyền và thiên nhiên, nơi tái hiện những dấu ấn lịch sử sâu sắc của vùng đất Bình Định, thu hút du khách và nhà nghiên cứu trong và ngoài nước.',
        'address' => 'Khối 1, thị trấn Phú Phong, Tây Sơn, Bình Định',
        'time' => '7h00 - 11-30 và 13h30 - 17h00 hằng ngày',
        'distance' => '50 km về hướng Tây Bắc',
        'assets' => ['baotangquangtrung1.jpg','baotangquangtrung2.jpg','baotangquangtrung3.jpg','baotangquangtrung4.jpg','baotangquangtrung5.jpg']
    ],
    'daikinhthien' => [
        'name' => 'Đài Kính Thiên',
        'desc' => 'Đài Kính Thiên (Đàn Tế Trời Đất) - Tây Sơn, Bình Định là công trình tâm linh và lịch sử được xây dựng từ năm 2011-2012 trên đỉnh Núi Ấn, thôn Hòa Sơn, xã Bình Tường, huyện Tây Sơn. Đây được xem là nơi ba anh em Tây Sơn - Nguyễn Nhạc, Nguyễn Huệ và Nguyễn Lữ - từng lập đàn tế trời để nhận ấn kiếm và khởi nghiệp chống giặc, hướng đến thống nhất đất nước . Đài gồm ba cấp bậc tượng trưng cho Thiên-Địa-Nhân, với 183 bậc đá Hoàng Đạo dẫn lên khu đàn tế, kiến trúc uy nghiêm giữa khung cảnh non nước linh thiêng. Đây không chỉ là điểm du lịch tâm linh hấp dẫn mà còn là nơi tổ chức lễ tế cáo trời đất, cầu mong mưa thuận gió hòa, quốc thái dân an.',
        'address' => 'Núi Ấn, thôn Hòa Sơn, xã Bình Tường, Tây Sơn, Bình Định',
        'time' => '07h00 - 17h00 hằng ngày',
        'distance' => '25km về phía Đông Bắc',
        'assets' => ['daikinhthien1.jpg','daikinhthien2.jpg','daikinhthien3.jpg','daikinhthien4.jpg','daikinhthien5.jpg']
    ],
    'thapbanhit' => [
        'name' => 'Tháp Bánh Ít',
        'desc' => 'Tháp Bánh Ít, còn gọi là Tháp Bạc hay Yang Mtian (ngôn ngữ J’rai), là cụm di tích Chăm Pa quý giá tọa lạc trên ngọn đồi thôn Đại Lộc, xã Phước Hiệp, huyện Tuy Phước, Bình Định. Được xây dựng vào cuối thế kỷ XI - đầu thế kỷ XII, quần thể gồm bốn ngọn tháp - tháp Cổng, tháp Bia, tháp Hỏa và tháp Chính cao nhất (khoảng 29-30m). Kiến trúc chuyển tiếp giữa phong cách Mỹ Sơn A1 và Bình Định, sử dụng chất liệu gạch nung cùng chi tiết hoa văn tinh xảo, trang trí phù điêu và tượng thần Hindu như Shiva. Với hình dáng giống chiếc bánh ít, Tháp Bánh Ít không chỉ là thắng cảnh lịch sử mà còn là điểm check-in ấn tượng và địa danh tôn vinh giá trị văn hóa Chăm còn lưu giữ đến hôm nay.',
        'address' => 'Thôn Đại Lộc, xã Phước Hiệp, Tuy Phước, Bình Định',
        'time' => '07h00 - 18h00 hằng ngày',
        'distance' => '20-25km về hướng Tây Bắc',
        'assets' => ['thapbanhit1.jpg','thapbanhit2.jpg','thapbanhit3.jpg','thapbanhit4.jpg','thapbanhit5.jpg']
    ],
    'thapduonglong' => [
        'name' => 'Tháp Chăm Dương Long',
        'desc' => 'Tháp Dương Long là cụm di tích Chăm cổ kính và hùng vĩ, gồm 3 tòa tháp bằng gạch xếp thẳng hàng theo trục Bắc-Nam. Được xây dựng vào cuối TK XII - đầu TK XIII, đây là cụm tháp cao nhất Đông Nam Á còn tồn tại, với chiều cao lần lượt khoảng 39m (tháp giữa), 33-36m (tháp Nam), và 32-34m (tháp Bắc). Kiến trúc phản chiếu phong cách Champa Bình Định phối hợp hài hòa cùng nghệ thuật điêu khắc Khmer, với các họa tiết sống động và chi tiết hoa văn cầu kỳ độc đáo trên thân tháp. Mỗi tháp thờ một vị thần Ấn Độ giáo: Brahma (Bắc), Visnu (Nam) và Siva (Giữa). Đây không chỉ là chứng tích văn hóa Chăm quan trọng mà còn là điểm du lịch lịch sử hấp dẫn và mang tính khám phá sâu sắc.',
        'address' => 'Nằm giữa thôn An Chánh (xã Bình Tây) và thôn Vân Tường (xã Bình Hòa), Tây Sơn, Bình Định',
        'time' => '07h00 - 18h00 hằng ngày',
        'distance' => '50km về hướng Tây Bắc',
        'assets' => ['thapduonglong1.jpg','thapduonglong2.jpg','thapduonglong3.jpg','thapduonglong4.jpg','thapduonglong5.jpg']
    ],
    'hamho' => [
        'name' => 'Hầm Hô',
        'desc' => 'Hầm Hô là điểm đến sinh thái tuyệt đẹp nằm giữa đại ngàn Tây Sơn, được ví như “Vịnh Hạ Long thu nhỏ” vì vẻ đẹp hoang sơ của suối, rừng xanh, và đá cuội với đủ hình thù tự nhiên. Dòng sông Kút dài khoảng 3 km uốn lượn qua các tảng đá nhiều tầng lớp như Đá Bàn Cờ, Đá Đôi, hang động kỳ bí và thác trắng xóa, tạo nên khung cảnh hữu tình, mát mẻ. Nơi đây còn là căn cứ lịch sử của nghĩa quân Tây Sơn, nơi Võ Văn Dũng luyện binh và Mai Xuân Thưởng tổ chức kháng chiến chống Pháp. Du khách đến tham gia các hoạt động như chèo thuyền, câu cá, tắm suối, leo bàn cờ đá hoặc khám phá hang động.',
        'address' => 'Thôn Phú Mỹ (hoặc Phú Lâm), xã Tây Phú, Tây Sơn, Bình Định',
        'time' => '07h00 - 17h00 hằng ngày',
        'distance' => '50km về hướng Tây Bắc',
        'assets' => ['hamho1.jpg','hamho2.jpg','hamho3.jpg','hamho4.jpg','hamho5.jpg']
    ],
    'vungchua' => [
        'name' => 'Núi Vũng Chua',
        'desc' => 'Núi Vũng Chua, nằm trong phường Ghềnh Ráng, TP. Quy Nhơn, Bình Định, với độ cao khoảng 600m so với mực nước biển, nổi bật như “cao nguyên giữa thành phố biển” và được ví là “Đà Lạt thu nhỏ” của vùng duyên hải. Đỉnh núi tạo nên tầm nhìn ngoạn mục: bạn có thể phóng mắt ngắm toàn cảnh Quy Nhơn theo hình vòng cung, đầm Thị Nại và biển Quy Hòa ôm trọn phía xa. Với thảm thực vật đa dạng, khí hậu trong lành và nhiều đường mòn, đây là nơi lý tưởng để leo bộ, săn mây, cắm trại hoặc đón bình minh và hoàng hôn đẹp như mơ.',
        'address' => 'Phường Ghềnh Ráng, TP. Quy Nhơn, Bình Định',
        'time' => 'Mở cửa tự do 24/7',
        'distance' => '4-9km về hướng Đông Nam',
        'assets' => ['vungchua1.jpg','vungchua2.jpg','vungchua3.jpg','vungchua4.jpg','vungchua5.jpg']
    ],
    'muirong' => [
        'name' => 'Mũi Vi Rồng',
        'desc' => 'Mũi Vi Rồng, nằm tại thôn Tân Phụng, xã Mỹ Thọ, huyện Phù Mỹ, Bình Định, là ghềnh đá khổng lồ uốn mình ra biển, tựa như một con rồng mạnh mẽ vươn ra đại dương. Các tảng đá có hình dạng kỳ thú cùng hang động nhỏ xuyên thấu biển tạo nên khung cảnh thiên nhiên vô cùng ấn tượng. Theo truyền thuyết, khi Cao Biền trấn yểm long mạch, đã “chém” rồng, làm rơi vảy và ngộ ra đá son đỏ rực – ngày nay vẫn thỉnh thoảng được tìm thấy lẫn cát.',
        'address' => 'Thôn Tân Phụng, xã Mỹ Thọ, Phù Mỹ, Bình Định',
        'time' => 'Mở cửa tự do 24/7',
        'distance' => '70km về hướng phía Bắc',
        'assets' => ['muirong1.jpg','muirong2.jpg','muirong3.jpg','muirong4.jpg','muirong5.jpg']
    ],
];
?>
<div class="content-wrapper">
    <?php
    if(isset($places[$id])) {
        $p = $places[$id];
        ?>
        <div class="row">
            <div class="col-12">
                <h1 class="mb-4"><?php echo $p['name']; ?></h1>
            </div>
            <div class="col-md-7">
                <div class="card mb-4">
                    <div class="card-body">
                        <p class="lead"><?php echo $p['desc']; ?></p>
                        <hr>
                        <p><strong>Địa chỉ:</strong> <?php echo $p['address']; ?></p>
                        <p><strong>Thời gian tham quan:</strong> <?php echo $p['time']; ?></p>
                        <p><strong>Khoảng cách từ trung tâm Quy Nhơn:</strong> <?php echo $p['distance']; ?></p>
                    </div>
                </div>
            </div>
            <div class="col-md-5">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title mb-3">Hình ảnh</h5>
                        <div class="row g-2">
                            <?php foreach($p['assets'] as $img): ?>
                            <div class="col-6">
                                <img src="assets/<?php echo $img; ?>" class="img-fluid rounded" alt="<?php echo $p['name']; ?>">
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
    } else {
        ?>
        <div class="alert alert-warning">
            <h4 class="alert-heading">Không tìm thấy địa điểm!</h4>
            <p>Vui lòng kiểm tra lại đường dẫn hoặc quay về <a href="diadiem.php">trang địa điểm</a>.</p>
        </div>
        <?php
    }
    ?>
</div>
<?php include 'footer.php'; ?>