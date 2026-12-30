<?php
class Booking{
    private $conn;
    public function __construct($conn){
        $this -> conn = $conn;
    }

    public function getBooking($userId = null, $filter = []){
        $sql = "SELECT b.booking_code, u.name customer, pb.name booth, pk.name package, b.booking_date, b.total_price, b.status, COALESCE(p.status, 'belum bayar') payment, p.id pay_id
            from booking b join users u
            on u.id = b.user_id
            join photobooths pb on pb.id = b.photobooth_od
            join packages pk on pk.id = b.package_id
            left join payments p on p.id = (select max(id) from payments where booking_id = b.id)
            where 1=1";
        $data = [];
        if ($userId){
            $sql .= "and b.user_id = ?";
            $data[':user'] = $userId;
        }
        if (!empty($filter['from'])){
            $sql .= " and (u.name like :q1 or b.booking_code like :q2)";
            $data[':q1'] = $data[':q2'] = "%".$filter['q']."%";
        }
        if (!empty($filter['from'])){
            $sql .= " and b.booking_date >= :dari";
            $data['dari'] = $filter['from'];
        }
        if (!empty($filter['to'])){
            $sql .= " and b.booking_date <= :sampai";
            $data[':sampai'] = $filter['to'];
        }
        $stmt = $this -> conn -> prepare($sql." order by b.booking_data desc");
        $stmt -> execute($data);
        return $stmt -> fetchAll(PDO::FETCH_ASSOC);

    }

    public function getSummary($rows){
        $hasil = ['total' => count($rows), 'pending' => 0, 'verified' => 0, 'income' => 0];
        foreach ($rows as $row){
            if ($row['payment'] === 'pending'){
                $hasil['pending']++;
            } elseif ($row['payment'] === 'verified'){
                $hasil['verified']++;
                $hasil['income'] += $row['total_price'];
            }
        }
        return $hasil;
    }
}