<?php include 'header.php';
$id = $_GET['id'] ?? '';
$heroes = [
    'quangtrung' => [
        'name' => 'Quang Trung - Nguyễn Huệ',
        'desc' => 'Vua Quang Trung, tên thật là Nguyễn Huệ (1753-1792), là một trong những anh hùng dân tộc vĩ đại nhất trong lịch sử Việt Nam. Ông sinh ra tại làng Tây Sơn, nay thuộc huyện Tây Sơn, tỉnh Bình Định, trong thời kỳ đất nước chia cắt và loạn lạc bởi sự tranh giành quyền lực giữa các tập đoàn phong kiến Trịnh - Nguyễn. Trong bối cảnh xã hội bất ổn, đời sống nhân dân lầm than, Nguyễn Huệ cùng hai người anh là Nguyễn Nhạc và Nguyễn Lữ đã lãnh đạo cuộc khởi nghĩa Tây Sơn, nổi dậy chống lại sự áp bức của các thế lực phong kiến và thống nhất đất nước. <br>
        Dưới ngọn cờ nghĩa quân Tây Sơn, Nguyễn Huệ thể hiện rõ tài năng quân sự xuất chúng, sự quyết đoán và ý chí kiên cường. Ông đã liên tiếp giành nhiều chiến thắng lớn: đánh bại chúa Nguyễn ở phía Nam, tiêu diệt họ Trịnh ở phía Bắc, chấm dứt hơn hai thế kỷ chia cắt Đàng Trong - Đàng Ngoài. Sau khi giành được quyền kiểm soát đất nước, ông lên ngôi Hoàng đế vào năm 1788, lấy niên hiệu là Quang Trung, và chọn Phú Xuân (nay là Huế) làm kinh đô. <br>
        Chiến công lẫy lừng và được ghi nhớ nhất của vua Quang Trung chính là chiến thắng Ngọc Hồi - Đống Đa vào mùa xuân năm 1789. Khi nhà Thanh đưa 29 vạn quân sang xâm lược nước ta nhằm phục hồi nhà Lê, vua Quang Trung đã nhanh chóng tổ chức cuộc hành quân thần tốc ra Bắc. Chỉ trong vòng chưa đầy 5 ngày, ông cùng đại quân vượt hàng nghìn cây số, đánh tan quân xâm lược, giải phóng Thăng Long (Hà Nội ngày nay), buộc quân Thanh phải rút lui. Chiến thắng này không chỉ là dấu ấn vĩ đại trong lịch sử dân tộc mà còn khẳng định tài thao lược và lòng yêu nước sâu sắc của ông. <br>
        Không chỉ nổi bật trong lĩnh vực quân sự, vua Quang Trung còn là nhà cải cách táo bạo và có tầm nhìn xa. Ông đã đề xuất nhiều chính sách cải tổ tiến bộ như: dùng chữ Nôm làm văn tự chính thức thay cho chữ Hán, cải tổ giáo dục, thi cử, tổ chức lại bộ máy hành chính, xây dựng nền kinh tế tự chủ, chú trọng phát triển nông nghiệp, thương mại và quân đội. Những chính sách này thể hiện khát vọng xây dựng một quốc gia hùng cường, văn minh, độc lập. <br>
        Tuy nhiên, vua Quang Trung mất sớm vào năm 1792 khi mới 39 tuổi, để lại nhiều tiếc nuối cho dân tộc. Sau khi ông qua đời, triều đại Tây Sơn dần suy yếu và sụp đổ. Dù vậy, tên tuổi và sự nghiệp của vua Quang Trung vẫn luôn là niềm tự hào to lớn, là biểu tượng của tinh thần yêu nước, trí tuệ và khí phách Việt Nam. Ông được nhân dân tôn kính và ghi nhớ như một vị minh quân kiệt xuất trong lịch sử.',
        'assets' => 'quangtrung.jpg'
    ],
    'nguyenvanthieu' => [
        'name' => 'Nguyễn Văn Thiệu',
        'desc' => 'Anh hùng nổi tiếng của Bình Định...',
        'assets' => 'nguyenvanthieu.jpg'
    ],
];
if(isset($heroes[$id])) {
    $h = $heroes[$id];
    echo "<h2>{$h['name']}</h2>
    <img src='assets/{$h['assets']}' class='img-fluid hero-detail-img mb-3' alt='{$h['name']}'>
    <p>{$h['desc']}</p>";
} else {
    echo "<p>Không tìm thấy thông tin anh hùng.</p>";
}
include 'footer.php';
?>