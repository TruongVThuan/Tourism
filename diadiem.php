<?php include 'header.php'; ?>
<h2 class="text-center mb-4">Địa Điểm Du Lịch Nổi Bật</h2>
<h3>Bãi Biển</h3>
<div class="row mb-4">
  <?php
  $beaches = [
    ['id'=>'kyco','name'=>'Kỳ Co','img'=>'kyco1.jpg'],
    ['id'=>'eogio','name'=>'Eo Gió','img'=>'eogio1.jpg'],
    ['id'=>'quyhoa','name'=>'Bãi biển Quy Hòa','img'=>'bienquyhoa1.jpg'],
    ['id'=>'ghenhrang','name'=>'Ghềnh Ráng Tiên Sa','img'=>'ghenhrang1.jpg'],
  ];
  foreach($beaches as $b) {
    echo '<div class="col-md-3 mb-3">
      <div class="card">
        <img src="assets/'.$b['img'].'" class="card-img-top" alt="'.$b['name'].'">
        <div class="card-body">
          <h5 class="card-title">'.$b['name'].'</h5>
          <a href="chitietdiadiem.php?id='.$b['id'].'" class="btn btn-primary">Xem chi tiết</a>
        </div>
      </div>
    </div>';
  }
  ?>
</div>
<h3>Di Tích Lịch Sử</h3>
<div class="row mb-4">
  <?php
  $historics = [
    ['id'=>'baotangquangtrung','name'=>'Bảo tàng Quang Trung','img'=>'baotangquangtrung1.jpg'],
    ['id'=>'daikinhthien','name'=>'Đài Kính Thiên','img'=>'daikinhthien1.jpg'],
    ['id'=>'thapbanhit','name'=>'Tháp Bánh Ít','img'=>'thapbanhit1.jpg'],
    ['id'=>'thapduonglong','name'=>'Tháp Chăm Dương Long','img'=>'thapduonglong1.jpg'],
  ];
  foreach($historics as $h) {
    echo '<div class="col-md-3 mb-3">
      <div class="card">
        <img src="assets/'.$h['img'].'" class="card-img-top" alt="'.$h['name'].'">
        <div class="card-body">
          <h5 class="card-title">'.$h['name'].'</h5>
          <a href="chitietdiadiem.php?id='.$h['id'].'" class="btn btn-primary">Xem chi tiết</a>
        </div>
      </div>
    </div>';
  }
  ?>
</div>
<h3>Thiên Nhiên</h3>
<div class="row mb-4">
  <?php
  $natures = [
    ['id'=>'hamho','name'=>'Hầm Hô','img'=>'hamho2.jpg'],
    ['id'=>'vungchua','name'=>'Núi Vũng Chua','img'=>'vungchua1.jpg'],
    ['id'=>'muirong','name'=>'Mũi Vi Rồng','img'=>'muirong1.jpg'],
  ];
  foreach($natures as $n) {
    echo '<div class="col-md-3 mb-3">
      <div class="card">
        <img src="assets/'.$n['img'].'" class="card-img-top" alt="'.$n['name'].'">
        <div class="card-body">
          <h5 class="card-title">'.$n['name'].'</h5>
          <a href="chitietdiadiem.php?id='.$n['id'].'" class="btn btn-primary">Xem chi tiết</a>
        </div>
      </div>
    </div>';
  }
  ?>
</div>
<?php include 'footer.php'; ?>