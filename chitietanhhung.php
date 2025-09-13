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
    'nguyennhac' => [
        'name' => 'Nguyễn Nhạc',
        'desc' => 'Nguyễn Nhạc (khoảng 1741-1793) là anh cả trong ba anh em Tây Sơn - Nguyễn Nhạc, Nguyễn Huệ và Nguyễn Lữ - những người đã lãnh đạo cuộc khởi nghĩa nông dân Tây Sơn nổi tiếng trong lịch sử Việt Nam vào thế kỷ XVIII. Ông sinh ra tại ấp Kiên Mỹ, xã Tây Sơn, phủ Quy Nhơn (nay là huyện Tây Sơn, tỉnh Bình Định), trong một gia đình nông dân. Trước khi khởi nghĩa, Nguyễn Nhạc từng hành nghề buôn trầu, nhờ đó ông có điều kiện tiếp xúc với nhiều tầng lớp trong xã hội, hiểu rõ nỗi khổ của người dân và ấp ủ ý chí đứng lên chống lại chế độ phong kiến thối nát. <br>
        Năm 1771, Nguyễn Nhạc cùng hai em khởi xướng phong trào Tây Sơn, kêu gọi nhân dân nổi dậy chống lại các thế lực thống trị lúc bấy giờ là chúa Nguyễn ở Đàng Trong và chúa Trịnh ở Đàng Ngoài. Nhờ tài tổ chức, mưu lược và tinh thần đoàn kết, nghĩa quân Tây Sơn nhanh chóng phát triển mạnh mẽ, thu hút đông đảo người dân tham gia. <br>
        Năm 1773, nghĩa quân đánh chiếm phủ Quy Nhơn và đến năm 1776, Nguyễn Nhạc kiểm soát hầu hết vùng đất Đàng Trong. Đến năm 1778, ông xưng đế, lấy hiệu là Thái Đức hoàng đế, đặt kinh đô tại thành Đồ Bàn (Bình Định), mở đầu cho triều đại Tây Sơn. <br>
        Tuy nhiên, sau khi xưng đế, mối quan hệ giữa ba anh em dần rạn nứt, đặc biệt là giữa Nguyễn Nhạc và Nguyễn Huệ. Những bất đồng trong việc quản lý và chia quyền lực đã dẫn đến cuộc xung đột giữa hai người vào năm 1787. Dù sau đó được hòa giải, nhưng sự chia rẽ này khiến nội bộ Tây Sơn suy yếu. <br>
        Nguyễn Nhạc mất năm 1793, chỉ một năm sau cái chết của em trai Nguyễn Huệ (Quang Trung). Dù sự nghiệp chính trị và quân sự không rực rỡ bằng em trai, Nguyễn Nhạc vẫn được xem là người đặt nền móng cho cuộc khởi nghĩa Tây Sơn và có công lớn trong việc đánh đổ chế độ phong kiến mục nát, khơi dậy tinh thần dân tộc và lòng yêu nước trong nhân dân Việt Nam.',
        'assets' => 'nguyennhac.jpg'
    ],
    'nguyenlu' => [
        'name' => 'Nguyễn Lữ',
        'desc' => 'Nguyễn Lữ (?-1795) là em út trong ba anh em Tây Sơn: Nguyễn Nhạc, Nguyễn Huệ và Nguyễn Lữ - những người đã cùng nhau lãnh đạo phong trào khởi nghĩa Tây Sơn vào thế kỷ XVIII. Ông sinh ra tại ấp Kiên Mỹ, xã Tây Sơn, phủ Quy Nhơn (nay thuộc huyện Tây Sơn, tỉnh Bình Định), trong một gia đình nông dân. Trong ba anh em, Nguyễn Lữ là người ít nổi bật hơn về mặt quân sự, nhưng ông vẫn đóng vai trò quan trọng trong việc hình thành và duy trì chính quyền Tây Sơn ở một số vùng trọng yếu. <br>
        Sau khi phong trào Tây Sơn giành được nhiều thắng lợi, năm 1788, Nguyễn Lữ được Nguyễn Huệ phong làm Đông Định Vương và được giao cai quản vùng Gia Định (Nam Bộ ngày nay). Tuy nhiên, trong thời gian cai trị, ông gặp phải nhiều khó khăn do sự nổi dậy của các lực lượng trung thành với nhà Nguyễn (chúa Nguyễn Ánh - sau này là vua Gia Long). Trước sức ép ngày càng lớn từ quân Nguyễn Ánh và do thiếu kinh nghiệm điều hành chính trị - quân sự, Nguyễn Lữ buộc phải rút lui khỏi Gia Định. <br>
        Sau thất bại ở Gia Định, Nguyễn Lữ trở về đất Tây Sơn. Không lâu sau đó, ông lâm bệnh và mất vào năm 1795, trong bối cảnh nội bộ triều đình Tây Sơn đang có nhiều biến động sau cái chết của vua Quang Trung Nguyễn Huệ (1792) và Thái Đức Nguyễn Nhạc (1793). Cái chết của Nguyễn Lữ đánh dấu sự kết thúc vai trò của ba anh em Tây Sơn trong việc chèo lái vận mệnh triều đại do chính họ dựng nên. <br>
        Dù không có nhiều chiến tích quân sự hay cải cách nổi bật như hai người anh, Nguyễn Lữ vẫn là một nhân vật có công lớn trong buổi đầu của cuộc khởi nghĩa Tây Sơn. Ông góp phần củng cố lực lượng, mở rộng ảnh hưởng và duy trì chính quyền ở các địa phương trong thời kỳ biến động. Ba anh em Tây Sơn - trong đó có Nguyễn Lữ - mãi mãi được ghi nhớ trong lịch sử dân tộc như những người đã dám đứng lên đấu tranh vì công lý, độc lập và hạnh phúc của nhân dân.',
        'assets' => 'nguyenlu.jpg'
    ],
    'buithixuan' => [
        'name' => 'Bùi Thị Xuân',
        'desc' => 'Bùi Thị Xuân (?-1802) là một trong những nữ tướng tài ba và anh dũng nhất trong lịch sử phong trào Tây Sơn nói riêng và lịch sử Việt Nam nói chung. Bà quê ở huyện Tuy Phước, tỉnh Bình Định, nổi tiếng từ nhỏ với tính cách mạnh mẽ, gan dạ và giỏi võ nghệ. Tương truyền rằng bà từng dùng sức mình đánh hổ cứu người và sớm bộc lộ khí chất của một người anh hùng. <br>
        Khi phong trào Tây Sơn bùng nổ vào cuối thế kỷ XVIII, Bùi Thị Xuân gia nhập nghĩa quân và trở thành một trong những tướng lĩnh trụ cột của lực lượng này. Bà được biết đến không chỉ với tài cầm quân mà còn bởi lòng trung nghĩa, tinh thần chiến đấu quả cảm và lòng trung thành tuyệt đối với triều đại Tây Sơn. Bà là phu nhân của tướng Trần Quang Diệu - một danh tướng khác của triều đình Tây Sơn, và hai vợ chồng thường cùng nhau xông pha trận mạc, đóng góp nhiều công lao cho sự nghiệp thống nhất đất nước và bảo vệ nền độc lập dân tộc. <br>
        Trong nhiều chiến dịch lớn, Bùi Thị Xuân trực tiếp chỉ huy binh lính, đặc biệt là đội quân tượng binh (voi chiến) - một lực lượng đặc biệt lợi hại của Tây Sơn. Bà từng tham gia các trận đánh quan trọng như chống quân Nguyễn Ánh ở miền Trung và giữ thành Quy Nhơn. Tài năng và sự dũng cảm của bà khiến ngay cả kẻ thù cũng phải kính nể. <br>
        Tuy nhiên, sau khi vua Quang Trung Nguyễn Huệ qua đời (1792), triều đại Tây Sơn dần suy yếu. Trong các cuộc tấn công cuối cùng của quân Nguyễn Ánh (sau này là vua Gia Long), thành trì Tây Sơn lần lượt thất thủ. Năm 1802, Bùi Thị Xuân bị bắt sau khi thất trận cùng chồng và con gái. Bà bị quân Nguyễn xử tử bằng cách vô cùng tàn khốc - bị voi giày, còn con gái bị xử chém. Cái chết anh dũng của bà trở thành biểu tượng bất khuất của người phụ nữ Việt Nam yêu nước.<br>
        Dù hy sinh trong bi tráng, Bùi Thị Xuân đã để lại hình ảnh đẹp đẽ trong lòng nhân dân như một nữ anh hùng gan dạ, trung liệt. Tên tuổi bà được lưu danh trong lịch sử và được vinh danh tại nhiều ngôi trường, con đường, tượng đài trên khắp cả nước. Bà là niềm tự hào của Bình Định và của cả dân tộc Việt Nam.',
        'assets' => 'buithixuan.jpg'
    ],
    'maixuanthuong' => [
        'name' => 'Mai Xuân Thưởng',
        'desc' => 'Mai Xuân Thưởng là một nhà yêu nước, lãnh tụ phong trào Cần Vương nổi tiếng ở Bình Định vào cuối thế kỷ XIX. Ông sinh năm 1860 tại làng Phước Quả, xã Bình Thành, huyện Tuy Viễn (nay là xã Bình Tường, huyện Tây Sơn, tỉnh Bình Định). Ngay từ nhỏ, ông đã nổi tiếng thông minh, học giỏi và đặc biệt có lòng yêu nước sâu sắc trong bối cảnh đất nước bị thực dân Pháp xâm lược. <br>
        Khi phong trào Cần Vương bùng nổ sau thất thủ kinh đô Huế năm 1885, hưởng ứng chiếu Cần Vương của vua Hàm Nghi, Mai Xuân Thưởng đã cùng các nghĩa sĩ đứng lên khởi nghĩa chống Pháp ở vùng Bình Định - một trong những trung tâm kháng chiến mạnh mẽ nhất lúc bấy giờ. Ông tổ chức lực lượng, xây dựng căn cứ kháng chiến tại vùng núi An Trường, phối hợp với nhiều nghĩa quân như Nguyễn Thiện Thuật, Trần Quý Cáp… gây cho thực dân Pháp nhiều tổn thất. <br>
        Mai Xuân Thưởng nổi bật không chỉ vì tài thao lược mà còn bởi tấm lòng kiên trung, đạo đức trong sáng, sống giản dị, gần gũi với nhân dân. Ông từng nhiều lần từ chối những lời dụ hàng của thực dân Pháp, quyết chiến đấu đến cùng vì độc lập dân tộc. Sau một thời gian hoạt động kháng chiến, do tương quan lực lượng quá chênh lệch và bị phản bội, ông bị bắt vào năm 1887. <br>
        Dù bị tra tấn dã man, Mai Xuân Thưởng vẫn giữ trọn khí tiết của một người yêu nước. Ông bị triều đình bù nhìn thân Pháp xử chém tại Gò Bồi, để lại tấm gương sáng chói về lòng trung nghĩa. Tên tuổi ông mãi mãi được người dân Bình Định và cả nước ghi nhớ, là biểu tượng bất khuất của tinh thần yêu nước thời kỳ đầu chống Pháp. Nhiều con đường, trường học, di tích ở Bình Định và các tỉnh thành khác ngày nay mang tên ông để tưởng nhớ công lao to lớn ấy.',
        'assets' => 'maixuanthuong.jpg'
    ],
    'tranquangdieu' => [
        'name' => 'Trần Quang Diệu',
        'desc' => 'Trần Quang Diệu (?-1802) là một danh tướng kiệt xuất của triều đại Tây Sơn, đồng thời là phu quân của nữ tướng Bùi Thị Xuân. Ông quê ở xã Phù Ly, huyện Tuy Viễn (nay thuộc huyện Phù Cát, tỉnh Bình Định), xuất thân từ một gia đình nông dân nghèo nhưng sớm nổi bật bởi trí tuệ và tài năng quân sự vượt trội. <br>
        Trần Quang Diệu gia nhập phong trào Tây Sơn từ những ngày đầu và nhanh chóng trở thành một trong những tướng lĩnh trụ cột dưới trướng của vua Quang Trung Nguyễn Huệ. Ông nổi tiếng với tính cách điềm đạm, cẩn trọng, mưu lược sâu sắc và luôn giữ vững tinh thần trung quân ái quốc. Trong suốt sự nghiệp cầm quân, ông từng chỉ huy nhiều trận đánh lớn, góp phần quan trọng vào việc thống nhất đất nước và bảo vệ chính quyền Tây Sơn. <br>
        Một trong những chiến công nổi bật nhất của Trần Quang Diệu là cuộc tiến công đánh chiếm thành Diên Khánh (Khánh Hòa ngày nay) và giữ vững vùng đất Nam Trung Bộ trước sức ép của quân Nguyễn Ánh. Sau này, ông được giao trọng trách làm Tổng chỉ huy quân đội Tây Sơn ở mặt trận phía Nam, cùng với vợ là Bùi Thị Xuân tổ chức huấn luyện quân sĩ, xây dựng tượng binh, và giữ gìn vùng trọng yếu của triều đình. <br>
        Sau khi vua Quang Trung qua đời vào năm 1792, triều đình Tây Sơn bắt đầu suy yếu do nội bộ chia rẽ và áp lực từ quân Nguyễn Ánh ngày càng gia tăng. Trần Quang Diệu vẫn giữ vững khí tiết, trung thành với nhà Tây Sơn và nỗ lực bảo vệ đất nước đến cùng. Tuy nhiên, sau khi kinh đô Phú Xuân thất thủ năm 1801 và nghĩa quân dần tan rã, ông cùng vợ và nhiều tướng lĩnh khác bị bắt. <br>
        Năm 1802, Trần Quang Diệu bị triều Nguyễn xử tử tại Huế. Dù thất bại trong cuộc chiến giữ gìn chính quyền Tây Sơn, ông vẫn được người đời sau kính trọng như một vị tướng tài ba, trung nghĩa và kiên trung. Tên tuổi Trần Quang Diệu, cùng với Bùi Thị Xuân, đã trở thành biểu tượng của lòng yêu nước, ý chí kiên cường và khí phách anh hùng trong lịch sử dân tộc Việt Nam.',
        'assets' => 'tranquangdieu.jpg'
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