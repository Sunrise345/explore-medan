<?php
requireAdmin();
$fields=$modules[$table];
$label=array_shift($fields);
$id=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT);
$record=[];
$readSql=match($table){
    'destinations'=>DESTINATION_SQL,
    'destination_images'=>"SELECT *, SUBSTRING_INDEX(image_path, '/', -1) AS image FROM destination_images",
    default=>"SELECT * FROM $table"
};
$pk=$table==='destinations'?'d.id':'id';
if(isset($_GET['id'])){
    $record=$id?queryDB("$readSql WHERE $pk=?",[$id])->fetch():null;
    if($record && !empty($record['image'])) $record['image']=basename($record['image']);
    if(!$record){ http_response_code(404);exit('Data tidak ditemukan.'); }
}
$folder=__DIR__.'/../../assets/images/';
$photos=array_map('basename',glob($folder.'*.webp'));
$choices=['image'=>array_combine($photos,$photos)];
foreach(['category_id'=>'categories','destination_id'=>'destinations'] as $key=>$source){
    if(isset($fields[$key])) $choices[$key]=queryDB("SELECT id,name FROM $source ORDER BY name")->fetchAll(PDO::FETCH_KEY_PAIR);
}
$error='';
$notice='';
$highlight=null;
$receipt=$_SESSION['admin_receipt'][$table]??null;
unset($_SESSION['admin_receipt'][$table]);
if(POST){
    $created=null;
    $db=getDatabaseConnection();
    try{
        if(input('action')==='delete' && $id){
            $db->beginTransaction();
            queryDB("DELETE FROM $table WHERE id=?",[$id]);
            if($table==='destination_images') normalizeCover($record['destination_id']);
            $db->commit();
            $_SESSION['admin_receipt'][$table]=['id'=>$id,'action'=>'delete'];
            redirect("index.php?m=$table#hasil");
        }
        $data=[];
        foreach($fields as $key=>$title){
            $v=trim(input($key));
            if($key==='image' && ($_FILES['photo']['error']??UPLOAD_ERR_NO_FILE)!==UPLOAD_ERR_NO_FILE){
                $file=$_FILES['photo'];
                $tmp=$file['tmp_name'];
                if($file['error']!==UPLOAD_ERR_OK || $file['size']>2097152 ||
                    strtolower(pathinfo($file['name'],PATHINFO_EXTENSION))!=='webp' ||
                    !is_uploaded_file($tmp) || (new finfo(FILEINFO_MIME_TYPE))->file($tmp)!=='image/webp' ||
                    !($size=@getimagesize($tmp)) || $size[2]!==IMAGETYPE_WEBP || $size[0]*$size[1]>20000000)
                    throw new InvalidArgumentException('Unggah WebP valid hingga 2 MB dan 20 megapiksel.');
                $v=bin2hex(random_bytes(16)).'.webp';
                if(!move_uploaded_file($tmp,$folder.$v)) throw new InvalidArgumentException('Foto gagal disimpan.');
                $created=$folder.$v;
            }elseif(isset($choices[$key])){
                if(!isset($choices[$key][$v])) throw new InvalidArgumentException("Pilih $title yang tersedia.");
            }else{
                $limit=in_array($key,['description','content'])?10000:120;
                if(!preg_match("/^.{1,$limit}$/usD",$v)) throw new InvalidArgumentException("$title wajib diisi, maksimal $limit karakter.");
            }
            $data[$key]=$v;
        }
        $db->beginTransaction();
        if(isset($data['image'])){
            $path='assets/images/'.$data['image'];
            unset($data['image']);
            if($table==='destination_images'){
                $data['image_path']=$path;
                if($id && $record['destination_id']!=$data['destination_id']) $data['is_cover']=0;
            }
        }
        $assign=implode('=?, ',array_keys($data)).'=?';
        $params=array_values($data);
        if($id) $params[]=$id;
        queryDB($id?"UPDATE $table SET $assign WHERE id=?":"INSERT INTO $table SET $assign",$params);
        $savedId=$id ?: (int)$db->lastInsertId();
        if($table==='destinations'){
            $cover=queryDB('SELECT id FROM destination_images WHERE destination_id=? ORDER BY is_cover DESC,id LIMIT 1 FOR UPDATE',[$savedId])->fetchColumn();

            if($cover){
                queryDB(
                    'UPDATE destination_images SET image_path=?,is_cover=1 WHERE id=?',
                    [$path,$cover]
                );
            }else{
                queryDB(
                    'INSERT INTO destination_images(destination_id,image_path,caption,is_cover) VALUES(?,?,?,1)',
                    [$savedId,$path,$data['name']]
                );
            }
        }elseif($table==='destination_images'){
            if($id) normalizeCover($record['destination_id']);
            normalizeCover($data['destination_id']);
        }
        $db->commit();
        $_SESSION['admin_receipt'][$table]=[
            'id'=>$savedId,
            'action'=>$id?'diperbarui':'ditambahkan'
        ];
        redirect("index.php?m=$table#hasil");
    }catch(PDOException|InvalidArgumentException $ex){
        if($db->inTransaction()) $db->rollBack();
        if($created) unlink($created);
        if($ex instanceof PDOException){
            $code=(int)($ex->errorInfo[1]??0);
            error_log("Explore Medan $table SQLSTATE ".$ex->getCode()." MySQL $code");
            $error=match($code){
                1062=>"Nama sudah digunakan. Pilih nama $label yang berbeda.",
                1451=>$table==='destinations'?"Masih ada artikel atau foto terkait. Periksa galeri dan artikel terlebih dahulu.":"Kategori masih dipakai. Pindahkan destinasi ke kategori lain terlebih dahulu.",
                1452=>"Kategori atau destinasi tidak ditemukan. Muat ulang halaman dan pilih kembali.",
                1142=>"Akun database tidak memiliki izin untuk mengubah data.",
                1364=>"Periksa kelengkapan data.",
                default=>"Data gagal disimpan. Hubungi administrator."
            };
        }else{
            $error=$ex->getMessage();
        }
    }
}
$rows=queryDB("$readSql ORDER BY $pk DESC")->fetchAll();
if(!POST && $receipt){
    $pos=array_search($receipt['id'],array_column($rows,'id'));
    if($receipt['action']==='delete'){
        if($pos===false) $notice="$label berhasil dihapus.";
        else $error="Data masih ditemukan setelah penghapusan.";
    }elseif($pos===false){
        $error="Data belum ditemukan setelah disimpan. Periksa database sebelum mencoba lagi.";
    }else{
        $highlight=$receipt['id'];
        $name=$rows[$pos][array_key_first($fields)];
        $notice="$label “{$name}” berhasil ".$receipt['action']." (ID $highlight).";
    }
}

function normalizeCover(int $destinationId): void
{
    $first=queryDB(
        'SELECT id FROM destination_images
         WHERE destination_id=?
         ORDER BY is_cover DESC,id
         LIMIT 1 FOR UPDATE',
        [$destinationId]
    )->fetchColumn();

    if($first!==false){
        queryDB(
            'UPDATE destination_images
             SET is_cover=(id=?)
             WHERE destination_id=?',
            [$first,$destinationId]
        );
    }
}
