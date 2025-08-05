<!DOCTYPE html>
<html lang="en">
  <?php include_once 'includes/head.php'; ?>
  <body>
   
    <?php include_once 'includes/header.php'; ?>
   
   
    <div class="product-big-title-area">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="product-bit-title text-center">
                        <h2>Outlets</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="single-product-area">
        <div class="zigzag-bottom"></div>
        <div class="container">
            <div class="row">
                <div class="col-md-12 col-sm-12">
                        <div class="outlets-form">
                            <form  action="<?= base_url('Home/outlets')  ?>" method="post" >
                                  <div class="form-group row ">
                                    <label for="staticEmail" class="col-sm-2 col-form-label">Company</label>
                                    <div class="col-sm-10">
                                        <select name="outletsCompany" class="form-control">
                                            <?php foreach($barndName as $value): ?>
                                            <option value="<?= $value['brand_id'] ?>"><?= $value['brand_name'] ?> </option>  
                                            <?php endforeach ?>
                                        </select>
                                    </div>
                                  </div>
                                  <div class="form-group row">
                                    <label for="inputPassword" class="col-sm-2 col-form-label">City</label>
                                    <div class="col-sm-10">
                                      <select name="outletsCity" class="form-control">
                                        <?php foreach($cityName as $cityName) : ?>
                                        <option value="<?= $cityName['outlet_city'] ?>"><?= $cityName['outlet_city'] ?> </option>  
                                        <?php endforeach ?>
                                        </select>
                                    </div>
                                  </div>
                                    <button type="submit" class="btn btn-default">Go </button>
                            </form>
                        </div>
                        <div class="outlet-view">
                             <?php if($outletData){?>
                            <div class="container">
                                
                                <?php if($outletData[0]['outlet_logo']) { ?>
                                <img src="<?= base_url('uploads/outlets/').$outletData[0]['outlet_logo']; ?>" alt="<?= $outletData[0]['outlet_logo']; ?>" class="mt-3">
                                <?php } else { ?>
                                <img src="<?= base_url('uploads/products/itech.webp'); ?>" alt="<?= $outletData[0]['outlet_logo']; ?>" class="mt-3">
                                <?php } ?>
                                <ul class="list-group">
                                    <?php foreach($outletData as $outletData): ?>
                                          <li class="list-group-item list-group-item-action">
                                              <div class="row">
                                                <div class="col-sm-8">
                                                    <?= $outletData['outlet_address'] ?>
                                                 </div>
                                                 <div class="col-sm-4">
                                                    <?= $outletData['outlet_city'] ?>
                                                 </div>
                                              </div>
                                          </li>
                                  <?php endforeach; ?>
                                  
                                </ul>
                                <?php } else{  echo "";  } ?>
                            </div>
                        </div>
                           
                    
                    
                </div>
            </div>
            
        </div>
    </div>
    
    <?php include_once 'includes/footer.php'; ?>
    
    <?php include_once 'includes/js_files.php'; ?>
  </body>
</html>