<?php include 'header.php'; ?>
<?php
$foods = [
    'ca' => [
        'name' => 'Cá',
        'desc' => '<h6>Cá Mai</h6> Cá mai là loại cá nhỏ, thân trong suốt, sống thành từng đàn gần bờ biển Bình Định. Khi còn sống, cá bơi rất nhanh và thường xuất hiện nhiều vào mùa xuân hè. Cá mai tươi có vị ngọt thanh và không tanh, nên rất được ưa chuộng để chế biến món gỏi. Sau khi đánh bắt, cá được làm sạch, lóc bỏ xương rồi trộn với chanh, tỏi, ớt và đậu phộng rang tạo thành món gỏi cá mai - đặc sản nổi tiếng. Ngoài ra, cá mai còn được dùng để nấu cháo, làm nước mắm hoặc rim mặn ngọt ăn với cơm nóng cũng rất ngon miệng.
        <h6>Cá Mú</h6> Cá mú là loài cá da trơn, thân dày, thịt trắng và dai, sống ở các rạn đá ven biển Bình Định. Cá mú còn sống có giá trị kinh tế cao vì thịt thơm ngon, ít xương và chứa nhiều dinh dưỡng. Ngư dân thường đánh bắt cá mú bằng câu hoặc lưới ở vùng nước sâu. Khi được đưa vào bờ, cá mú tươi được giữ sống trong bể để bán cho nhà hàng hoặc người dân. Các món nổi bật từ cá mú gồm có cá mú hấp xì dầu, cá mú nấu chua, lẩu cá mú, hoặc nướng muối ớt. Mỗi món ăn đều giữ nguyên vị ngọt tự nhiên và dai ngon của thịt cá.
        <h6>Cá Dìa</h6> Cá dìa có thân dẹp, hình tròn, vảy sáng bạc, sống nhiều ở vùng biển gần đảo Nhơn Lý, Cù Lao Xanh. Khi còn sống, cá dìa rất khỏe, thường ăn rong biển và có hương vị đặc trưng. Sau khi đánh bắt, cá thường được làm sạch và chế biến ngay để giữ độ tươi. Cá dìa nướng mọi, cá dìa kho nghệ, hoặc cá dìa hấp cuốn bánh tráng là những món phổ biến. Thịt cá dìa mềm, béo và thơm, ăn kèm rau sống, nước mắm tỏi ớt rất ngon và đậm vị miền Trung. Đây là món ăn quen thuộc trong bữa cơm gia đình người Bình Định.
        <h6>Cá Ngừ Đại Dương</h6> Cá ngừ đại dương là đặc sản trứ danh của biển Bình Định, đặc biệt ở cảng cá Quy Nhơn và Tam Quan. Khi còn sống, cá ngừ rất lớn, có thể nặng từ 30 đến hơn 100kg, thân dài, da trơn màu xanh đen, sống ở vùng biển khơi. Ngư dân thường câu cá ngừ bằng tàu đánh bắt xa bờ, mất nhiều ngày mới trở về bờ. Thịt cá ngừ đỏ tươi, chắc và ngọt, thích hợp chế biến nhiều món như: cá ngừ đại dương áp chảo, sashimi, cá ngừ nướng, cá ngừ kho thơm, mắt cá ngừ tiềm thuốc bắc - một đặc sản độc đáo của Bình Định. Cá ngừ không chỉ là nguyên liệu cho các món ăn ngon mà còn mang lại giá trị xuất khẩu cao cho ngư dân địa phương.',
        'place' => 'Các nhà hàng hải sản tại TP. Quy Nhơn',
        'price' => 'Cá Mai: 80.000 - 120.000 VNĐ/kg <br>
        Cá Mú: 250.000 - 450.000 VNĐ/kg <br>
        Cá Dìa: 120.000 - 180.000 VNĐ/kg <br>
        Cá Ngừ Đại Dương: 100.000 - 200.000 VNĐ/kg (Mắt cá ngừ đại dương (đặc sản): 40.000 - 70.000 VNĐ/cặp)',
        'images' => ['ca1.jpg','ca2.jpg','ca3.jpg','ca4.jpg','ca5.jpg'],
    ],
    'tom' => [
        'name' => 'Tôm',
        'desc' => '<h6>Tôm hùm Bông</h6> Tôm bông là loại tôm biển cao cấp, thân dài, vỏ mỏng, có các vệt sọc bông nổi bật chạy dọc thân. Khi còn sống, tôm bông khỏe mạnh, bơi nhanh, thường sống ở vùng biển sâu, đáy cát hoặc gần rạn san hô. Tôm bông được đánh giá cao vì thịt ngọt, săn chắc và không bở. Sau khi đánh bắt, tôm được giữ sống trong bể oxy hoặc ướp lạnh để giữ độ tươi. Tôm bông thường được hấp nguyên con, nướng muối ớt, hoặc làm tôm bông cháy tỏi - món đặc sản đậm đà hương vị biển. Ngoài ra, tôm bông còn được dùng trong các nhà hàng cao cấp để chế biến món sashimi, lẩu hải sản hoặc sốt bơ tỏi. Giá thành cao nhưng chất lượng xứng đáng với danh tiếng “vua của các loại tôm biển”.
        <h6>Tôm hùm Xanh</h6> Tôm hùm xanh là đặc sản nổi tiếng ở vùng biển Phù Cát và Phù Mỹ (Bình Định), thân màu xanh đậm, chân có đốm trắng và hai râu dài đặc trưng. Khi còn sống, tôm hùm xanh được nuôi trong lồng ở vùng biển sạch, nước sâu và trong. Loài này được đánh giá cao nhờ thịt chắc, ngọt, đậm vị và hàm lượng dinh dưỡng cao. Tôm hùm xanh sống thường được bán cho các nhà hàng hoặc xuất khẩu. Sau khi chế biến, có thể dùng để hấp bia, nướng phô mai, nướng bơ tỏi, hoặc nấu cháo tôm hùm. Mắt và đầu tôm còn được dùng nấu súp hoặc ninh lấy nước lèo. Đây là món ăn đặc biệt, thường phục vụ trong các bữa tiệc sang trọng hoặc dịp lễ tết.
        <h6>Tôm Sú</h6> Tôm sú là loại tôm nước lợ phổ biến, được nuôi nhiều ở đầm phá ven biển Bình Định như Đầm Thị Nại. Khi còn sống, tôm sú có vỏ dày, thân to, màu nâu sẫm pha xanh, dài từ 15-25 cm tùy kích cỡ. Loài tôm này lớn nhanh và có sức đề kháng cao, dễ nuôi trong điều kiện tự nhiên. Sau khi thu hoạch, tôm sú được bán sống hoặc đông lạnh để chế biến. Các món ăn từ tôm sú rất đa dạng như: hấp nước dừa, rang muối, chiên giòn, rim mặn ngọt hoặc nướng mọi. Tôm sú có thịt ngọt, dai vừa phải, không tanh, thích hợp với nhiều khẩu vị. Đây là nguyên liệu không thể thiếu trong các bữa cơm gia đình miền biển.
        <h6>Tôm Đất</h6> Tôm đất là loại tôm nhỏ, sống ở vùng cửa sông, đầm phá nước lợ tại Bình Định. Khi còn sống, tôm đất có màu hồng nhạt, thân mềm, kích thước chỉ bằng ngón tay út. Tuy không to lớn như tôm sú hay tôm hùm, nhưng tôm đất lại có vị ngọt thanh, vỏ mềm và rất dễ chế biến. Ngư dân thường đánh bắt tôm đất vào buổi sáng sớm để giữ độ tươi. Tôm đất được dùng để rim mặn ngọt, rang me, hấp gừng, nấu canh hoặc làm tôm khô. Ngoài ra, nhiều gia đình còn dùng tôm đất để kho quẹt hoặc làm mắm tôm chua, rất đậm đà hương vị miền Trung. Món ăn từ tôm đất tuy dân dã nhưng luôn được yêu thích bởi vị ngon tự nhiên và dễ chế biến.',
        'place' => 'Các nhà hàng hải sản tại TP. Quy Nhơn',
        'price' => 'Tôm hùm Bông: 600.000 - 900.000 VNĐ/kg <br>
        Tôm hùm Xanh: 900.000 - 1.500.000 VNĐ/kg <br>
        Tôm Sú: 250.000 - 400.000 VNĐ/kg <br>
        Tôm Đất: 120.000 - 180.000 VNĐ/kg',
        'images' => ['tom1.jpg','tom2.jpg','tom3.jpg','tom4.jpg','tom5.jpg'],
    ],
    'oc' => [
        'name' => 'Ốc',
        'desc' => '<h6>Ốc Hương</h6> Ốc hương là loại ốc biển cao cấp, vỏ nhỏ, xoắn, có hoa văn màu nâu vàng rất đẹp mắt. Khi còn sống, ốc hương có mùi thơm tự nhiên như mùi lá dứa, thịt dày, giòn và béo. Loài ốc này thường sống ở vùng cát ven biển Bình Định, được đánh bắt hoặc nuôi trong bể sạch. Ốc hương cần được ngâm sạch cát trước khi chế biến. Món phổ biến nhất là ốc hương hấp sả, giữ nguyên vị ngọt thơm tự nhiên. Ngoài ra còn có các món như ốc hương nướng muối ớt, rang me, xào bơ tỏi, đều rất được ưa chuộng tại các quán hải sản ven biển Quy Nhơn. Đây là loại ốc thường được phục vụ trong các buổi tiệc hoặc món ăn “đặc sản” cho du khách.
        <h6>Ốc Móng Tay</h6> Ốc móng tay có hình dạng dài, vỏ mỏng như chiếc móng tay người, sống ở vùng bãi triều cát bùn ven biển Bình Định. Khi còn sống, ốc rất nhanh nhẹn, chôn mình sâu dưới cát để tránh kẻ thù. Thịt ốc móng tay trắng, giòn, ngọt và chứa nhiều đạm. Sau khi bắt về, ốc phải được ngâm trong nước vo gạo hoặc ớt để nhả hết cát. Các món ngon từ ốc móng tay gồm: xào rau muống, xào tỏi, nướng mỡ hành hoặc hấp sả ớt. Đặc biệt, món ốc móng tay xào sa tế cay nồng rất được giới trẻ yêu thích. Món ăn không chỉ ngon mà còn rẻ, dễ tìm thấy ở các chợ hải sản hoặc quán bình dân ven biển.
        <h6>Ốc Len</h6> Ốc len là loại ốc nhỏ, có vỏ xoắn màu nâu sậm, sống ở vùng nước lợ - đặc biệt là các đầm phá và bãi bùn ở Bình Định. Khi còn sống, ốc len di chuyển chậm và ăn rong rêu, phù du. Sau khi bắt, cần ngâm kỹ để ốc nhả sạch bùn đất. Thịt ốc len mềm, béo, có vị ngọt nhẹ. Món ăn nổi bật nhất là ốc len xào dừa - ốc được xào với nước cốt dừa béo ngậy, cay nhẹ và thơm nồng, ăn bằng cách hút phần thịt bên trong rất thú vị. Ngoài ra, còn có các món như ốc len luộc sả, xào bơ cay, hoặc hấp gừng. Ốc len là món ăn chơi đặc trưng, thường xuất hiện trong các buổi tụ họp bạn bè ở các quán hải sản bình dân.
        <h6>Ốc Vòi Voi</h6> Ốc vòi voi là một trong những loài hải sản khổng lồ và quý hiếm, thường sống ở vùng biển sâu ven đảo hoặc các rạn san hô ngoài khơi Bình Định. Khi còn sống, ốc có thân dài và phần “vòi” nhô ra khỏi lớp vỏ to dày - chính là phần thịt chính, chứa nhiều đạm và khoáng chất. Ốc vòi voi có thể nặng từ 1-3kg/con, thịt dày, giòn, có vị ngọt tự nhiên và không tanh. Sau khi bắt lên, ốc được làm sạch, cắt bỏ phần dư, sau đó có thể ăn sống (sashimi với mù tạt), hấp gừng, nướng mỡ hành, hoặc xào sa tế. Thịt ốc dai, giòn sần sật, béo nhẹ nên rất được ưa chuộng tại các nhà hàng cao cấp. Ngoài ra, ốc vòi voi còn được xem như một “món ăn bổ dưỡng quý hiếm”, có giá trị cao cả về ẩm thực lẫn dinh dưỡng.',
        'place' => 'Các quán ốc tại TP. Quy Nhơn',
        'price' => 'Ốc Hương: 400.000 - 600.000 VNĐ/kg <br>
        Ốc Móng Tay: 150.000 - 250.000 VNĐ/kg <br>
        Ốc Len: 100.000 - 160.000 VNĐ/kg <br>
        Ốc Vòi Voi: 1.000.000 - 1.500.000 VNĐ/kg',
        'images' => ['oc1.jpg','oc2.jpg','oc3.jpg','oc4.jpg','oc5.jpg'],
    ],
    'so' => [
        'name' => 'Sò',
        'desc' => '<h6>Sò Huyết</h6> Sò huyết là loại hải sản sống ở vùng nước lợ, thường xuất hiện nhiều tại Đầm Thị Nại (Bình Định). Khi còn sống, sò huyết có vỏ màu nâu sẫm, gân dày và nhọn, bên trong là phần thịt đỏ đặc trưng do giàu hemoglobin - giúp bổ máu. Sò huyết thường được ngâm để nhả bùn, sau đó chế biến nhiều món như: sò huyết nướng mỡ hành, xào tỏi ớt, cháo sò huyết, hay luộc sả. Đặc biệt, món sò huyết tái chanh được nhiều thực khách ưa chuộng vì giữ trọn hương vị tươi ngọt. Vị béo, bùi, dai của sò huyết khiến nó luôn là món “must try” trong hành trình ẩm thực Quy Nhơn.
        <h6>Sò Lông</h6> Sò lông là loại sò vỏ đen nhám, có nhiều lông mịn bên ngoài nên dễ nhận biết. Sống ở vùng cửa biển, sò lông được khai thác nhiều tại các bãi triều ở Bình Định. Khi còn sống, sò có thịt mềm, vị ngọt đậm đà và dễ chế biến. Trước khi nấu, cần rửa sạch để loại bỏ lớp lông. Các món ăn phổ biến gồm: sò lông hấp sả, sò lông nướng mỡ hành, xào sa tế, hoặc sò lông luộc chấm muối tiêu chanh. Sò lông dễ ăn, có giá thành rẻ, nên rất được ưa chuộng trong các bữa ăn gia đình hay quán nhậu ven biển.
        <h6>Sò Mai</h6> Sò mai có hình dẹt, vỏ mỏng hình tam giác, sống bám ở đáy biển cát hoặc rạn san hô gần bờ biển Quy Nhơn. Khi còn sống, sò mai có lớp thịt trắng ngà và phần cồi thơm, ngọt - chính là phần tinh túy nhất. Cồi sò mai được tách ra và chế biến thành các món như: cháo sò mai, sò mai nướng mỡ hành, xào tỏi, hoặc sò mai nướng phô mai. Món nướng là lựa chọn phổ biến nhất vì giữ được độ giòn và vị ngọt tự nhiên. Đây là món ăn vừa dân dã, vừa có thể trở thành đặc sản cao cấp tùy cách chế biến và cách trình bày.
        <h6>Nghêu</h6> Nghêu là loại hải sản phổ biến, sống ở vùng bãi bùn ven biển Bình Định, thường được nuôi tự nhiên. Khi còn sống, nghêu có lớp vỏ trơn, màu trắng ngà hoặc vàng nâu. Thịt nghêu mềm, vị ngọt nhẹ và ít tanh. Sau khi ngâm cho nhả cát, nghêu được chế biến thành nhiều món ngon như: nghêu hấp sả, cháo nghêu, nghêu xào hành gừng, hoặc nấu canh chua. Món nghêu hấp Thái với vị cay chua đặc trưng cũng rất được yêu thích trong các quán ăn hiện đại. Nghêu là món hải sản quen thuộc, dễ ăn, bổ dưỡng, đặc biệt tốt cho hệ tiêu hóa.
        <h6>Sò Điệp</h6> Sò điệp có hình vỏ quạt, sống ở đáy biển cát sạch ngoài khơi Bình Định. Khi còn sống, sò điệp có cồi trắng, thịt dai giòn, ngọt và giàu dinh dưỡng. Cồi sò điệp là phần quý nhất, thường được tách ra để chế biến các món như: sò điệp nướng mỡ hành, sò điệp xào rau củ, nấu cháo, hoặc đút lò phô mai. Tại các nhà hàng cao cấp, cồi sò điệp còn được làm sashimi hoặc áp chảo bơ tỏi. Vị ngọt thanh, không tanh, dễ kết hợp với nhiều loại gia vị khiến sò điệp trở thành món ăn được giới sành ăn yêu thích.',
        'place' => 'Các quán hải sản tại TP. Quy Nhơn',
        'price' => 'Sò Huyết: 150.000 - 250.000 VNĐ/kg <br>
        Sò Lông: 100.000 - 150.000 VNĐ/kg <br>
        Sò Mai: 120.000 - 180.000 VNĐ/kg <br>
        Nghêu: 60.000 - 100.000 VNĐ/kg <br>
        Sò Điệp 300.000 - 600.000 VNĐ/kg',
        'images' => ['so1.jpg','so2.jpg','so3.jpg','so4.jpg','so5.jpg'],
    ],
    'cua' => [
        'name' => 'Cua',
        'desc' => '<h6>Cua Hoàng Đế</h6> Cua hoàng đế là loài cua khổng lồ, thường sống ở vùng biển lạnh như Alaska, Canada, nhưng hiện nay đã xuất hiện tại các nhà hàng cao cấp ở Việt Nam thông qua nhập khẩu. Khi còn sống, cua có vỏ gai góc, kích thước lớn (có thể 2-5kg/con), màu đỏ nâu đặc trưng. Thịt cua hoàng đế trắng, dai, ngọt thanh và thơm, đặc biệt tập trung ở phần chân và càng. Cách chế biến phổ biến nhất là hấp nguyên con, nướng phô mai, xào bơ tỏi, hoặc nấu súp cua hoàng đế. Đây là món ăn đắt đỏ, thường xuất hiện trong tiệc sang trọng hoặc buffet hải sản quốc tế.
        <h6>Cua Huỳnh Đế</h6> Cua huỳnh đế - còn gọi là "vua của các loài cua", là đặc sản cao cấp của vùng biển Bình Định, đặc biệt là ở thị xã Tam Quan, Phù Cát. Khi còn sống, cua có vỏ màu đỏ cam, thân to tròn, chân dài, lớp vỏ cứng như áo giáp, rất dễ nhận diện. Thịt cua huỳnh đế trắng, dai, thơm và rất ngọt, được đánh giá cao hơn cua thường. Các món ngon phổ biến gồm cua huỳnh đế hấp muối, nướng than hồng, hoặc cháo cua huỳnh đế - món ăn bổ dưỡng, rất tốt cho người bệnh, trẻ nhỏ và phụ nữ sau sinh. Do đánh bắt khó, sản lượng ít, giá cua huỳnh đế thường khá cao và được xem là đặc sản hiếm.
        <h6>Cua Thịt</h6>  Cua thịt là loại cua phổ biến, sống ở vùng biển cạn, đầm phá, có màu xanh xám đặc trưng. Khi còn sống, cua khỏe mạnh, yếm cứng và chân di chuyển nhanh. Thịt cua chắc, trắng, ngọt và thơm, rất thích hợp cho các món ăn bổ dưỡng. Cua thịt thường được hấp bia, nướng muối ớt, rang me hoặc cháy tỏi. Ngoài ra, cua thịt được dùng làm nguyên liệu chính cho bún riêu cua, cua xào miến, hay cháo cua. Loại cua này giàu protein, canxi, tốt cho xương và được nhiều gia đình ưa chuộng vì giá hợp lý, dễ mua tại chợ hải sản ven biển hoặc trong siêu thị.
        <h6> Cua Gạch</h6> Cua gạch là loại cua cái, đặc trưng bởi phần gạch son màu đỏ cam nằm ở đầu. Khi còn sống, cua gạch nặng, yếm to và thường được chọn lựa kỹ để đảm bảo có nhiều gạch. Gạch cua béo ngậy, thơm, tạo nên độ đậm đà cho món ăn. Các món từ cua gạch thường là cua gạch hấp bia, hấp sả, rang muối, hoặc nấu lẩu riêu cua. Gạch cua còn được dùng riêng để nấu bánh đa cua, chưng trứng hay xào bún. Cua gạch có giá cao hơn cua thịt vì độ hiếm và chất lượng dinh dưỡng cao. Đây là món thường được phục vụ trong tiệc gia đình hoặc nhà hàng cao cấp.',
        'place' => 'Các nhà hàng hải sản tại TP. Quy Nhơn',
        'price' => 'Cua Hoàng Đế: 1.800.000 - 3.000.000 VNĐ/kg <br>
        Cua Huỳnh Đế: 900.000 - 1.500.000 VNĐ/kg <br>
        Cua Thịt: 300.000 - 500.000 VNĐ/kg <br>
        Cua Gạch: 450.000 - 700.000 VNĐ/kg',
        'images' => ['cua1.jpg','cua2.jpg','cua3.jpg','cua4.jpg','cua5.jpg'],
    ],
    'hau' => [
        'name' => 'Hàu',
        'desc' => 'Hàu là loại nhuyễn thể sống bám vào đá, rạn san hô hoặc trụ cầu biển, đặc biệt nhiều ở các khu vực cửa sông, vùng biển Bình Định như Đầm Thị Nại. Khi còn sống, hàu có lớp vỏ sần sùi, cứng, thường dính từng chùm. Bên trong là phần thịt mềm, màu trắng sữa hoặc ngà, giàu kẽm, canxi và các khoáng chất tốt cho sức khỏe - đặc biệt là sinh lý nam giới. Sau khi được làm sạch và tách vỏ, hàu có thể ăn sống kèm mù tạt, hoặc chế biến thành nhiều món ngon như: Hàu nướng mỡ hành - béo ngậy, thơm lừng. Hàu nướng phô mai - đậm đà, phù hợp khẩu vị trẻ nhỏ. Hàu hấp sả, cháo hàu, hoặc hàu xào trứng - bổ dưỡng, dễ tiêu. Hàu là món ăn phổ biến tại các quán hải sản ven biển Quy Nhơn, giá cả hợp lý, được du khách rất ưa chuộng khi về với biển miền Trung.',
        'place' => 'Các quán hải sản ven biển Quy Nhơn',
        'price' => '15.000 - 30.000 VNĐ/con',
        'images' => ['hau1.jpg','hau2.jpg','hau3.jpg','hau4.jpg','hau5.jpg'],
    ],
    'bobien' => [
        'name' => 'Bọ biển',
        'desc' => 'Bọ biển là một loại hải sản vô cùng quý hiếm và độc đáo, sinh sống ở vùng biển sâu, chủ yếu ở miền Trung như Bình Định, Khánh Hòa, Phú Yên… Bọ biển có hình dáng giống như một con bọ cánh cứng phóng to, thân dài khoảng 20-40cm, vỏ cứng, có nhiều chân, màu nâu tím hoặc xám nhạt. Khi còn sống, bọ biển bò chậm, thích nghi với đáy biển sâu, lạnh, và được ngư dân đánh bắt rất khó khăn – thường vô tình dính lưới khi câu mực đại dương. Vì sống ở môi trường sâu và áp lực lớn, nên khi đưa lên mặt nước, bọ biển dễ chết nhanh và phải cấp đông ngay. Thịt bọ biển có vị ngọt, thơm, kết cấu giống như sự kết hợp giữa tôm hùm và cua gạch, giàu đạm và khoáng chất. Món ăn phổ biến gồm: Bọ biển hấp - giữ trọn hương vị tự nhiên, ngọt thịt, Bọ biển nướng mọi - lớp thịt săn, ăn với muối ớt xanh, Cháo bọ biển - món cực bổ, hiếm và cao cấp, Bọ biển sashimi (ít phổ biến, chỉ dùng khi thật tươi sống).',
        'place' => 'Nhà hàng hải sản cao cấp tại Quy Nhơn',
        'price' => '2.000.000 - 3.500.000 VNĐ/kg',
        'images' => ['bobien1.jpg','bobien2.jpg','bobien3.jpg','bobien4.jpg','bobien5.jpg'],
    ],
    'muc' => [
        'name' => 'Mực',
        'desc' => '<h6>Mực Lá</h6> Mực lá là loại mực to, thân dày, thân hình ngắn và rộng giống hình lá, da có màu nâu đỏ sẫm khi còn sống. Mực lá thường được ngư dân Bình Định đánh bắt gần bờ bằng lưới hoặc câu mực ban đêm. Ưu điểm nổi bật của mực lá là thịt dày, mềm, ngọt và dai nhẹ, đặc biệt thơm khi chế biến. Mực lá thích hợp với các món như: Mực lá nướng muối ớt, Mực hấp gừng, Mực xào hành cần, Lẩu mực lá.
        <h6>Mực Ống</h6> Mực ống có thân thon dài như ống tre, da màu hồng tím, mắt sáng và bơi nhanh khi còn sống. Đây là loại mực phổ biến, dễ đánh bắt và được tiêu thụ nhiều nhất ở Bình Định. Thịt mực ống giòn, ngọt, thích hợp cho cả món dân dã và nhà hàng. Món ngon từ mực ống gồm: Mực ống nhồi thịt sốt cà, Mực ống chiên giòn, Mực xào dưa chua, Mực nướng mọi.
        <h6>Mực Trứng</h6> Mực trứng có thân nhỏ, bụng chứa đầy trứng mực - là phần tinh túy nhất. Khi còn sống, mực có màu sáng, thân mềm và thường được đánh bắt vào mùa sinh sản (thường từ tháng 3-6). Mực trứng có vị ngọt béo, thơm đặc trưng khi nướng hoặc chiên. Món ăn phổ biến nhất là: Mực trứng nướng sa tế, Mực trứng chiên giòn, Mực hấp gừng tỏi, Mực trứng rim mặn ngọt.',
        'place' => 'Các nhà hàng hải sản tại TP. Quy Nhơn',
        'price' => 'Mực Lá: 300.000 - 450.000 VNĐ/kg <br>
        Mực Ống: 200.000 - 300.000 VNĐ/kg <br>
        Mực Trứng 180.000 - 280.000 VNĐ/kg',
        'images' => ['muc1.jpg','muc2.jpg','muc3.jpg','muc4.jpg','muc5.jpg'],
    ],
    'ghe' => [
        'name' => 'Ghẹ',
        'desc' => '<h6>Ghẹ Xanh</h6> Ghẹ xanh là loại ghẹ có vỏ màu xanh pha lốm đốm trắng, càng dài, thân mảnh. Khi còn sống, ghẹ xanh khỏe mạnh, di chuyển nhanh, lớp vỏ bóng mịn và sắc xanh rõ rệt - đó cũng là dấu hiệu nhận biết ghẹ tươi ngon. Thịt ghẹ xanh có độ ngọt thanh, săn chắc, ít bở nên rất được ưa chuộng trong các món hấp hoặc luộc. Món ngon từ ghẹ xanh bao gồm: Ghẹ hấp bia sả, giữ nguyên vị ngọt tự nhiên, Ghẹ rang me, đậm đà, chua ngọt hài hòa, Cháo ghẹ xanh, bổ dưỡng cho trẻ nhỏ, người ốm, Miến ghẹ, thường xuất hiện trong thực đơn nhà hàng hải sản.
        <h6>Ghẹ Đỏ</h6> Ghẹ đỏ (còn gọi là ghẹ lửa) có màu đỏ cam khi còn sống, thân nhỏ hơn ghẹ xanh nhưng phần thịt bên trong cũng ngọt và thơm không kém. Khi nấu chín, lớp vỏ đỏ rực nổi bật, rất đẹp mắt, thường được chọn để trang trí món ăn. Ghẹ đỏ tuy ít thịt hơn ghẹ xanh, nhưng giá mềm hơn, phù hợp cho món ăn bình dân. Các món phổ biến gồm: Ghẹ đỏ nướng mọi hoặc nướng muối ớt, Ghẹ đỏ hấp lá chanh, Canh ghẹ rau muống, Ghẹ xào sả ớt.',
        'place' => 'Các nhà hàng hải sản tại TP. Quy Nhơn',
        'price' => 'Ghẹ Xanh: 280.000 - 400.000 VNĐ/kg <br>
        Ghẹ Đỏ: 180.000 - 280.000 VNĐ/kg',
        'images' => ['ghe1.jpg','ghe2.jpg','ghe3.jpg','ghe4.jpg','ghe5.jpg'],
    ],
    'bachtuoc' => [
        'name' => 'Bạch tuộc',
        'desc' => 'Bạch tuộc là loài thân mềm có nhiều xúc tu, thường sống ven bờ đá hoặc đáy cát. Khi còn sống, bạch tuộc có màu xám, da trơn bóng và di chuyển linh hoạt bằng các xúc tu. Thịt bạch tuộc dai giòn, thơm và hơi ngọt, được xem là nguyên liệu lý tưởng cho các món ăn nhanh, lẩu hay nướng. Các món nổi bật từ bạch tuộc gồm: Bạch tuộc nướng sa tế, nồng cay và thơm nức mũi, Bạch tuộc xào cay Hàn Quốc (nakji bokkeum), Lẩu bạch tuộc với rau và nấm, Gỏi bạch tuộc Thái - chua cay lạ miệng.',
        'place' => 'Các quán hải sản tại TP. Quy Nhơn',
        'price' => '150.000đ - 250.000VNĐ/kg',
        'images' => ['bachtuoc1.jpg','bachtuoc2.jpg','bachtuoc3.jpg','bachtuoc4.jpg','bachtuoc5.jpg'],
    ],
    'nhum' => [
        'name' => 'Nhum biển',
        'desc' => 'Nhum biển, hay còn gọi là cầu gai, là loài sinh vật có vỏ gai nhọn, hình cầu, thường sống ở các rạn đá ven biển Bình Định. Khi còn sống, nhum có màu đen, bên trong chứa phần gạch (trứng) màu vàng hoặc cam. Gạch nhum béo ngậy, bổ dưỡng, được ví như “nhân sâm của biển”. Các món ngon từ nhum gồm: Nhum nướng mỡ hành, đậm đà và béo bùi, Cháo nhum, bổ dưỡng, rất tốt cho người bệnh và người lớn tuổi, Nhum ăn sống với mù tạt, kiểu sashimi, đậm chất biển.',
        'place' => 'Các quán hải sản ven biển Quy Nhơn',
        'price' => '30.000 - 50.000 VNĐ/con',
        'images' => ['nhum1.jpg','nhum2.jpg','nhum3.jpg','nhum4.jpg','nhum5.jpg'],
    ],
    'sua' => [
        'name' => 'Sứa',
        'desc' => 'Sứa là loài nhuyễn thể thân mềm, trong suốt, sống trôi nổi trên mặt nước biển. Khi mới đánh bắt, sứa chứa nhiều nước và có chất gây ngứa nhẹ nên cần sơ chế kỹ. Sau khi ngâm và rửa bằng nước muối hoặc chanh, sứa sẽ trong, dai và giòn. Sứa được dùng làm các món: Gỏi sứa trộn xoài xanh - giòn chua cay mát lạnh, Sứa trộn rau má/rau răm, ăn kèm bánh tráng, Bún sứa, đặc sản thanh mát tại Quy Nhơn, Canh sứa chua cay - món lạ miệng giải nhiệt ngày hè.',
        'place' => 'Các quán ăn ven biển Quy Nhơn',
        'price' => '60.000 - 100.000 VNĐ/kg',
        'images' => ['sua1.jpg','sua2.jpg','sua3.jpg','sua4.jpg','sua5.jpg'],
    ],
    // Đặc sản địa phương
    'banhitlagai' => [
        'name' => 'Bánh ít lá gai',
        'desc' => 'Bánh ít lá gai là món bánh truyền thống nổi tiếng của Bình Định, đặc biệt được ưa chuộng làm quà biếu, quà cưới hỏi. Bánh được làm từ bột nếp trộn lá gai giã nhuyễn, tạo nên lớp vỏ bánh màu đen óng, dẻo thơm. Nhân bánh thường gồm đậu xanh nấu nhuyễn trộn dừa sợi và đường, thỉnh thoảng có thêm mè rang. Từng chiếc bánh được gói khéo trong lá chuối, khi bóc ra tỏa hương thơm nhẹ, ăn vào mềm dẻo, béo bùi. Bánh ít thường thấy trong các dịp lễ, Tết hoặc cúng giỗ, thể hiện sự mộc mạc và chân thành của người miền Trung.',
        'place' => 'Các tiệm bánh truyền thống tại TP. Quy Nhơn',
        'price' => '55.000 - 7.000 VNĐ/cái (hoặc 60.000 - 80.000 VNĐ/chục)',
        'images' => ['banhitlagai1.jpg','banhitlagai2.jpg','banhitlagai3.jpg','banhitlagai4.jpg','banhitlagai5.jpg'],
    ],
    'banhhoi' => [
        'name' => 'Bánh hỏi',
        'desc' => 'Bánh hỏi là món ăn dân dã nhưng đầy tinh tế của Bình Định. Sợi bánh mỏng mịn được làm từ bột gạo, ép thành từng lớp mỏng rồi hấp chín. Khi ăn, người ta thoa nhẹ lớp dầu hẹ lên bánh cho thơm và bóng. Món này đặc biệt khi kết hợp với lòng heo luộc, cháo huyết và nước mắm tỏi ớt chua ngọt. Bánh hỏi lòng heo thường được phục vụ vào buổi sáng hoặc trong các dịp giỗ chạp, cưới hỏi. Đây không chỉ là món ăn mà còn là một phần văn hóa ẩm thực của người Bình Định.',
        'place' => 'Các quán ăn địa phương tại TP. Quy Nhơn',
        'price' => '30.000 - 50.000 VNĐ/phần (tùy phần nhỏ/lớn)',
        'images' => ['banhhoi1.jpg','banhhoi2.jpg','banhhoi3.jpg','banhhoi4.jpg','banhhoi5.jpg'],
    ],
    'nemchohuyen' => [
        'name' => 'Nem chợ huyện',
        'desc' => 'Nem Chợ Huyện là món nem chua truyền thống lâu đời của huyện Tuy Phước, Bình Định. Nem được làm từ thịt heo tươi xay nhuyễn, trộn với bì heo thái sợi, tỏi, tiêu, muối và thính, rồi gói trong lá chuối xanh. Sau vài ngày lên men, nem có vị chua nhẹ, thơm, ăn kèm với tỏi sống hoặc ớt là đúng kiểu dân miền Trung. Nem Chợ Huyện nhỏ xinh, dễ mang theo, thường được mua làm quà khi du lịch Bình Định. Đây là món ăn đơn giản nhưng gây “nghiện” bởi vị giòn, chua cay và thơm ngậy.',
        'place' => 'Các quán nem tại Bình Định',
        'price' => '5.000 - 7.000 VNĐ/cái (hoặc 50.000 - 70.000 VNĐ/chục)',
        'images' => ['nemchohuyen1.jpg','nemchohuyen2.jpg','nemchohuyen3.jpg','nemchohuyen4.jpg','nemchohuyen5.jpg'],
    ],
    'ruoubauda' => [
        'name' => 'Rượu Bầu Đá',
        'desc' => 'Rượu Bầu Đá là loại rượu nổi tiếng khắp cả nước, được nấu thủ công tại làng Bầu Đá (huyện An Nhơn). Rượu được chưng cất từ gạo ngon và nước giếng cổ, ủ trong chum đất và nấu bằng củi truyền thống. Rượu trong vắt, thơm nhẹ, nồng độ cao nhưng uống êm, không gây đau đầu. Người Bình Định thường dùng rượu Bầu Đá trong lễ Tết, đám tiệc, và còn xem đây là loại “dược tửu” tốt cho sức khỏe nếu uống điều độ. Rượu có nhiều loại như rượu nếp, rượu đậu xanh, rượu chuối hột...',
        'place' => 'Các cửa hàng đặc sản tại Bình Định',
        'price' => '100.000 - 150.000 VNĐ/lít (tùy loại)',
        'images' => ['ruoubauda1.jpg','ruoubauda2.jpg','ruoubauda3.jpg','ruoubauda4.jpg','ruoubauda5.jpg'],
    ],
    'debotayson' => [
        'name' => 'Dé bò Tây Sơn',
        'desc' => 'Dé bò là phần gân chân bò được chế biến công phu, nổi tiếng nhất ở vùng Tây Sơn – Bình Định. Sau khi làm sạch, dé được luộc kỹ rồi xé nhỏ, đem trộn gừng, tỏi, nước mắm ngon và một số gia vị đặc trưng. Dé bò có độ dai giòn sần sật, thấm đẫm gia vị, ăn kèm rau sống, chuối chát và bánh tráng nướng cực kỳ đưa miệng. Món này thường xuất hiện trong các bữa nhậu hoặc làm món khai vị đặc biệt tại các nhà hàng.',
        'place' => 'Các quán ăn đặc sản tại Tây Sơn, Bình Định',
        'price' => '150.000 - 200.000 VNĐ/phần',
        'images' => ['debotayson1.jpg','debotayson2.jpg','debotayson3.jpg','debotayson4.jpg','debotayson5.jpg'],
    ],
    'tre' => [
        'name' => 'Tré',
        'desc' => 'Tré là món đặc sản có cách làm độc đáo và hương vị riêng biệt. Thịt heo luộc (phần tai, mũi, bì) được thái mỏng, trộn thính gạo rang, riềng, tỏi, mè và ớt, sau đó gói chặt trong lớp lá chuối, bên ngoài quấn rơm khô – tạo nên hình dáng như một “đòn bánh nhỏ”. Sau vài ngày lên men tự nhiên, tré có vị chua nhẹ, giòn dai, thơm lừng mùi riềng. Khi ăn, tré được bóc ra, trộn thêm rau, khế chua, cuốn bánh tráng chấm mắm nêm. Món này rất được yêu thích trong các buổi tiệc hoặc làm mồi nhắm rượu.',
        'place' => 'Các cửa hàng đặc sản tại Bình Định',
        'price' => '30.000 - 50.000 VNĐ/đòn (loại nhỏ); 70.000 - 100.000 VNĐ/đòn lớn',
        'images' => ['tre1.jpg','tre2.jpg','tre3.jpg','tre4.jpg','tre5.jpg'],
    ],
    // Món ăn đường phố
    'banhxeo' => [
        'name' => 'Bánh xèo',
        'desc' => 'Bánh xèo tôm nhảy là đặc sản nổi tiếng của Bình Định, đặc biệt ở các vùng ven biển như Phù Mỹ, Phù Cát. Bánh được đổ bằng bột gạo xay loãng, tráng trên khuôn đất nung, thêm ít mỡ hành, rồi cho tôm đất còn sống nhảy tanh tách vào giữa bánh. Khi bánh chín vàng giòn, tôm chín vừa, tươi ngọt. Bánh ăn kèm rau sống, bánh tráng, cuốn lại và chấm với nước chấm đậu phộng béo ngậy pha mặn ngọt. Bánh nhỏ, vừa ăn, không dầu mỡ nên rất được yêu thích.',
        'place' => 'Các quán ăn vỉa hè tại TP. Quy Nhơn',
        'price' => '15.000 - 25.000 VNĐ/cái (hoặc 40.000 - 60.000đ/phần 3-4 cái)',
        'images' => ['banhxeo1.jpg','banhxeo2.jpg','banhxeo3.jpg','banhxeo4.jpg','banhxeo5.jpg'],
    ],
    'banhcanh' => [
        'name' => 'Bánh canh',
        'desc' => 'Bánh canh chả cá là món ăn sáng phổ biến ở Quy Nhơn - Bình Định. Sợi bánh canh thường làm từ bột gạo hoặc bột lọc, dai mềm vừa phải. Nước dùng được ninh từ xương heo và đầu cá nên ngọt thanh. Phần chả cá làm từ cá thu hoặc cá mối tươi, dai, thơm và không pha bột. Bánh canh có thể ăn kèm trứng cút, hành phi, tiêu và rau thơm, tạo nên một tô đầy đủ hương vị. Món này đặc biệt ngon vào buổi sáng se lạnh.',
        'place' => 'Các quán bánh canh tại TP. Quy Nhơn',
        'price' => '25.000 - 50.000 VNĐ/tô',
        'images' => ['banhcanh1.jpg','banhcanh2.jpg','banhcanh3.jpg','banhcanh4.jpg','banhcanh5.jpg'],
    ],
    'banhbeo' => [
        'name' => 'Bánh bèo',
        'desc' => 'Bánh bèo Bình Định nhỏ xinh, được đổ trong chén, với lớp bột mỏng làm từ bột gạo, khi chín mềm mịn, phía trên rắc tôm cháy xay nhuyễn, mỡ hành và da heo chiên giòn. Điểm đặc biệt là nước chấm – pha từ nước mắm cá cơm, tỏi ớt, chua ngọt đúng điệu. Khi ăn, chỉ cần chan nước mắm vào từng chén và xúc ăn trực tiếp. Bánh bèo ở Bình Định thường ăn theo mẹt, mỗi phần có từ 10-15 chén nhỏ.',
        'place' => 'Các quán ăn vặt tại TP. Quy Nhơn',
        'price' => '15.000 - 25.000 VNĐ/phần (10-12 chén)',
        'images' => ['banhbeo1.jpg','banhbeo2.jpg','banhbeo3.jpg','banhbeo4.jpg','banhbeo5.jpg'],
    ],
    'bunchaca' => [
        'name' => 'Bún chả cá',
        'desc' => 'Bún chả cá là món ăn trứ danh xứ biển Quy Nhơn. Bún trắng mềm, kết hợp cùng chả cá chiên và hấp - tất cả đều được làm từ cá tươi trong ngày, như cá thu, cá mối. Nước dùng trong, thanh vị nhưng ngọt tự nhiên từ xương cá. Khi ăn, thêm chút rau sống, hành ngò, ớt hiểm, là đã có tô bún đậm chất biển. Món này có thể dùng sáng - trưa - chiều đều ngon.',
        'place' => 'Các quán bún chả cá tại TP. Quy Nhơn',
        'price' => '25.000 - 50.000 VNĐ/tô',
        'images' => ['bunchaca1.jpg','bunchaca2.jpg','bunchaca3.jpg','bunchaca4.jpg','bunchaca5.jpg'],
    ],
    'bunmamnem' => [
        'name' => 'Bún mắm nêm',
        'desc' => 'Bún mắm nêm là món ăn dân dã nhưng cực kỳ “gây nghiện” với dân Bình Định. Tô bún gồm bún tươi, chả bò, nem, thịt luộc, rau sống, đu đủ ngâm và chan mắm nêm pha (từ mắm cá nguyên chất, tỏi, ớt, đường, chanh). Khi ăn trộn đều tất cả, mắm sánh, đậm đà, thơm nồng. Món này khá kén người ăn nhưng đã ăn quen thì mê mẩn vì hương vị độc đáo.',
        'place' => 'Các quán ăn địa phương tại TP. Quy Nhơn',
        'price' => '20.000 - 30.000 VNĐ/tô',
        'images' => ['bunmamnem1.jpg','bunmamnem2.jpg','bunmamnem3.jpg','bunmamnem4.jpg','bunmamnem5.jpg'],
    ],
    'bunram' => [
        'name' => 'Bún rạm',
        'desc' => 'Bún rạm là đặc sản độc đáo ở vùng đất Tuy Phước. Rạm là loài giống cua nhỏ, được giã nhuyễn, lọc lấy nước cốt rồi nấu lên cho đóng gạch, tạo nên nước dùng béo, đậm hương vị rạm đồng. Bún rạm ăn kèm bánh tráng nướng, rau sống, thêm tiêu, ớt, tỏi. Món này tuy mộc mạc nhưng lại rất đặc trưng vùng quê Bình Định.',
        'place' => 'Các quán ăn địa phương tại TP. Quy Nhơn',
        'price' => '20.000 - 30.000 VNĐ/tô',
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