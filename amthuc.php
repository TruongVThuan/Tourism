<?php include 'header.php'; ?>
<div class="container py-5">
        <h2 class="text-center mb-4">Đặc Sản Ẩm Thực Bình Định</h2>

        <h3>Hải Sản</h3>
        <div class="row mb-4">
        <?php
        $haisan = [
          ['id'=>'ca','name'=>'Cá','img'=>'ca.jpg'],
          ['id'=>'tom','name'=>'Tôm','img'=>'tom.jpg'],
          ['id'=>'oc','name'=>'Ốc','img'=>'oc.jpg'],
          ['id'=>'so','name'=>'Sò','img'=>'so.jpg'],
          ['id'=>'cua','name'=>'Cua','img'=>'cua.jpg'],
          ['id'=>'hau','name'=>'Hàu','img'=>'hau.jpg'],
          ['id'=>'bobien','name'=>'Bọ biển','img'=>'bobien.jpg'],
          ['id'=>'muc','name'=>'Mực','img'=>'muc.jpg'],
          ['id'=>'ghe','name'=>'Ghẹ','img'=>'ghe.jpg'],
          ['id'=>'bachtuoc','name'=>'Bạch tuộc','img'=>'bachtuoc.jpg'],
          ['id'=>'nhum','name'=>'Nhum biển','img'=>'nhum.jpg'],
          ['id'=>'sua','name'=>'Sứa','img'=>'sua.jpg'],
        ];
        foreach($haisan as $h) {
          echo '<div class="col-md-3 mb-3">
            <div class="card">
              <img src="assets/'.$h['img'].'" class="card-img-top" alt="'.$h['name'].'">
              <div class="card-body">
                <h5 class="card-title">'.$h['name'].'</h5>
                <a href="chitietamthuc.php?id='.$h['id'].'" class="btn btn-primary">Xem chi tiết</a>
              </div>
            </div>
          </div>';
        }
        ?>
        </div>

        <h3>Đặc Sản Địa Phương</h3>
        <div class="row mb-4">
        <?php
        $dacsan = [
          ['id'=>'banhitlagai','name'=>'Bánh ít lá gai','img'=>'banhitlagai.jpg'],
          ['id'=>'banhhoi','name'=>'Bánh hỏi','img'=>'banhhoi.jpg'],
          ['id'=>'nemchohuyen','name'=>'Nem chợ huyện','img'=>'nemchohuyen.jpg'],
          ['id'=>'ruoubauda','name'=>'Rượu Bầu Đá','img'=>'ruoubauda.jpg'],
          ['id'=>'debotayson','name'=>'Dé bò Tây Sơn','img'=>'debotayson.jpg'],
          ['id'=>'tre','name'=>'Tré','img'=>'tre.jpg'],
        ];
        foreach($dacsan as $d) {
          echo '<div class="col-md-3 mb-3">
            <div class="card">
              <img src="assets/'.$d['img'].'" class="card-img-top" alt="'.$d['name'].'">
              <div class="card-body">
                <h5 class="card-title">'.$d['name'].'</h5>
                <a href="chitietamthuc.php?id='.$d['id'].'" class="btn btn-primary">Xem chi tiết</a>
              </div>
            </div>
          </div>';
        }
        ?>
        </div>

        <h3>Món Ăn Đường Phố</h3>
        <div class="row mb-4">
        <?php
        $street = [
          ['id'=>'banhxeo','name'=>'Bánh xèo','img'=>'banhxeo.jpg'],
          ['id'=>'banhcanh','name'=>'Bánh canh','img'=>'banhcanh.jpg'],
          ['id'=>'banhbeo','name'=>'Bánh bèo','img'=>'banhbeo.jpg'],
          ['id'=>'bunchaca','name'=>'Bún chả cá','img'=>'bunchaca.jpg'],
          ['id'=>'bunmamnem','name'=>'Bún mắm nêm','img'=>'bunmamnem.jpg'],
          ['id'=>'bunram','name'=>'Bún rạm','img'=>'bunram.jpg'],
        ];
        foreach($street as $s) {
          echo '<div class="col-md-3 mb-3">
            <div class="card">
              <img src="assets/'.$s['img'].'" class="card-img-top" alt="'.$s['name'].'">
              <div class="card-body">
                <h5 class="card-title">'.$s['name'].'</h5>
                <a href="chitietamthuc.php?id='.$s['id'].'" class="btn btn-primary">Xem chi tiết</a>
              </div>
            </div>
          </div>';
        }
        ?>
        </div>
    </div>
<?php include 'footer.php'; ?>