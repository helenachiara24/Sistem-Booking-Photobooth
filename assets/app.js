$('#regForm').on('submit',function(e){
  if($('[name=password]').val()!==$('[name=confirm]').val()){e.preventDefault();alert('Konfirmasi password tidak sama.');}
});
$('.toggle').on('click',function(){
  const show=$('#pw').attr('type')==='password';
  $('#pw').attr('type',show?'text':'password');$(this).text(show?'Sembunyikan':'Tampilkan');
});
$('#forgot').on('click',e=>{e.preventDefault();alert('Silakan hubungi admin untuk reset password.');});
const $f=$('#filter'),adm=$f.data('admin')==1,rp=n=>'Rp '+Number(n).toLocaleString('id-ID');
const badge={pending:['Menunggu','warning'],verified:['Lunas','success'],rejected:['Ditolak','danger'],'belum bayar':['Belum bayar','secondary']};
function load(){
  $.getJSON($f.data('url'),$f.serialize()).done(function(d){
    const $b=$('#rows').empty(),month={};
    d.rows.forEach(r=>{
      const $tr=$('<tr>'),td=v=>$('<td>').text(v).appendTo($tr);
      td(r.booking_code);if(adm)td(r.customer);
      td(r.booth);td(r.package);td(r.booking_date);td(rp(r.total_price));if(!adm)td(r.status);
      const [t,c]=badge[r.payment],$s=$('<td>').appendTo($tr);
      $('<span>').addClass('badge text-bg-'+c).text(t).appendTo($s);
      if(adm&&r.payment==='pending')$('<button class="btn btn-sm btn-outline-secondary ms-2 verify">Verifikasi</button>').data('id',r.pay_id).appendTo($s);
      if(r.payment==='verified'){const m=r.booking_date.slice(0,7);month[m]=(month[m]||0)+Number(r.total_price);}
      $b.append($tr);
    });
    if(!d.rows.length)$b.html('<tr><td colspan="7">Belum ada booking yang cocok.</td></tr>');
    $.each(d.summary,(k,v)=>$('#s-'+k).text(k==='income'?rp(v):v));
    const keys=Object.keys(month).sort().slice(-6),max=Math.max(...Object.values(month),1),$c=$('#chart').empty();
    keys.forEach(k=>$('<div>').css('height',month[k]/max*80+'%').attr('title',rp(month[k])).append($('<small>').text(k.slice(5)+'/'+k.slice(2,4))).appendTo($c));
  }).fail(()=>$('#rows').html('<tr><td colspan="7">Gagal memuat data. Muat ulang halaman.</td></tr>'));
}
if($f.length){load();$f.on('submit',e=>{e.preventDefault();load();});}
$('#rows').on('click','.verify',function(){
  $.post($f.data('url').replace('bookings','verify'),{id:$(this).data('id'),csrf:$f.data('csrf')}).done(load).fail(()=>alert('Verifikasi gagal.'));
});