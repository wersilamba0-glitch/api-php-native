<?php
namespace Src\Controllers;
 class HealthController extends BaseController{
    public function show(){$this->ok(['status'=>'ok','time'=>date('c')
    ]);
}

public function version(){
    $this ->ok([
        'version'=>'1.0.0',
        'name'=> 'API PHP Native',
        'timescamp' => time()
    ]);

}
public function contract(){
    include "api-contract.php";
}
 }
