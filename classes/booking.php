<?php
class Booking{
  public function __construct(private PDO $db){}
  // $userId null = semua transaksi (admin)
  public function search(?int $userId,array $f=[]){
    $sql="SELECT b.booking_code,u.name customer,pb.name booth,pk.name package,b.booking_date,b.total_price,b.status,
      COALESCE(p.status,'belum bayar') payment,p.id pay_id
      FROM bookings b JOIN users u ON u.id=b.user_id JOIN photobooths pb ON pb.id=b.photobooth_id
      JOIN packages pk ON pk.id=b.package_id
      LEFT JOIN payments p ON p.id=(SELECT MAX(id) FROM payments WHERE booking_id=b.id) WHERE 1=1";
    $p=[];
    if($userId){$sql.=' AND b.user_id=?';$p[]=$userId;}
    if(!empty($f['q'])){$sql.=' AND (u.name LIKE ? OR b.booking_code LIKE ?)';array_push($p,"%{$f['q']}%","%{$f['q']}%");}
    if(!empty($f['status'])){$sql.=' AND b.status=?';$p[]=$f['status'];}
    if(!empty($f['from'])){$sql.=' AND b.booking_date>=?';$p[]=$f['from'];}
    if(!empty($f['to'])){$sql.=' AND b.booking_date<=?';$p[]=$f['to'];}
    $s=$this->db->prepare($sql.' ORDER BY b.booking_date DESC');$s->execute($p);return $s->fetchAll();
  }
  public function summary(array $rows){
    $pay=array_count_values(array_column($rows,'payment'));
    $income=0;foreach($rows as $r) if($r['payment']==='verified') $income+=$r['total_price'];
    return ['total'=>count($rows),'pending'=>$pay['pending']??0,'verified'=>$pay['verified']??0,'income'=>$income];
  }
}