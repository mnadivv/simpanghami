'use strict';
const cases = [
 {
  name:'Beasiswa Impian',
  message:'“Selamat! Kamu lolos beasiswa. Balas pesan pribadi ini dalam 15 menit untuk mengonfirmasi penerimaan.”',
  actions:['Cek pengumuman di portal kampus','Balas dulu supaya kuota aman','Abaikan tanpa memeriksa'],
  branch:['Kamu membuka sendiri portal kampus.','Pengirim mendesak lagi. Kamu berhenti dan memeriksa portal.','Temanmu menerima pesan yang sama. Kalian mengecek portal bersama.'],
  source:'Portal menyebutkan bahwa penerima wajib mengonfirmasi lewat portal hingga Jumat. Panitia tidak menerima konfirmasi lewat pesan pribadi.',
  question:'Apa bukti terkuat bahwa permintaan itu keliru?',
  proof:['Ada kata “selamat”','Cara konfirmasi berbeda dari aturan resmi','Waktu untuk merespons sangat singkat'],
  correct:[0,1],
  feedback:['Kamu memeriksa pengumuman sebelum membalas.','Kamu sudah membalas sebelum memastikan sumbernya.','Menunda respons memberimu waktu, tetapi sumbernya belum diperiksa.'],
  why:'Portal hanya menerima konfirmasi di portal. Batas waktu singkat saja belum membuktikan keaslian pesan.'
 },
 {
  name:'Magang Idaman',
  message:'“Selamat masuk tahap wawancara! Kirim foto kartu identitas ke nomor pribadi saya sekarang agar jadwalmu segera diproses.”',
  actions:['Kirim foto agar cepat dijadwalkan','Tanya di grup apakah teman juga menerima pesan','Tunda pengiriman dan cek laman karier perusahaan'],
  branch:['Setelah mengirim foto dalam simulasi, kamu mengecek laman perusahaan.','Beberapa teman menerima pesan serupa. Kamu membuka laman rekrutmen.','Kamu membuka halaman rekrutmen perusahaan secara mandiri.'],
  source:'Laman karier menyatakan dokumen identitas hanya diminta setelah kontrak disetujui, melalui portal pegawai.',
  question:'Apa alasan terkuat untuk menolak permintaan tersebut?',
  proof:['Tahap dan kanal pengumpulan berbeda dari prosedur perusahaan','Teman juga sedang melamar magang','Pesan ditulis dengan bahasa formal'],
  correct:[2,0],
  feedback:['Kamu membagikan data sebelum memeriksa prosedur.','Pesan yang diterima banyak orang masih perlu diperiksa.','Kamu menahan data pribadi sambil memeriksa prosedur.'],
  why:'Perusahaan meminta dokumen setelah persetujuan kontrak melalui portal pegawai. Pesan meminta dokumen sebelum wawancara lewat nomor pribadi.'
 },
 {
  name:'Pesan dari Kampus',
  message:'Grup kelas ramai membagikan tangkapan layar bertuliskan “Ujian besok pindah ke Jumat”. Temanmu meminta kamu meneruskannya ke kelas lain.',
  actions:['Teruskan dengan tambahan “katanya”','Periksa tanggal dan jadwal di sistem akademik','Anggap benar karena banyak yang membagikan'],
  branch:['Pesanmu tersebar. Seorang teman menanyakan tanggal surat.','Kamu membandingkan arsip dan jadwal semester ini.','Ketua kelas mengirim jadwal terbaru untuk dibandingkan.'],
  source:'Tangkapan layar berasal dari semester lalu. Jadwal resmi semester berjalan masih mencantumkan ujian besok.',
  question:'Bukti apa yang paling menentukan?',
  proof:['Logo kampus terlihat jelas','Banyak mahasiswa mengirim pesan itu','Tanggal surat dan jadwal resmi terbaru berbeda'],
  correct:[1,2],
  feedback:['Keterangan “katanya” tetap bisa membuat orang salah jadwal.','Kamu memeriksa konteks sebelum meneruskan kabar.','Banyaknya pengirim tidak memastikan informasi masih berlaku.'],
  why:'Pengumuman lama bisa saja asli, tetapi berlaku untuk semester berbeda. Gunakan jadwal terbaru sebagai acuan.'
 }
];

const modal=document.querySelector('#demo');
if(modal){
 const content=modal.querySelector('#content');
 const meter=modal.querySelector('.meter div');
 modal.querySelector('.close').onclick=()=>modal.close();
 function render(step,title,story,ask,labels,select){
  meter.style.width=(step*25)+'%';
  const heading=document.createElement('h2');
  heading.tabIndex=-1;
  heading.textContent=title;
  const text=document.createElement('p');
  text.textContent=story;
  const prompt=document.createElement('strong');
  prompt.textContent=ask;
  content.replaceChildren(heading,text,prompt);
  labels.forEach((label,i)=>{
   const option=document.createElement('button');
   option.className='option';
   const key=document.createElement('b');
   key.textContent=step===3 ? i+1 : step===4 ? ['↻','→'][i] : 'ABC'[i];
   option.append(key,label);
   option.onclick=()=>select(i);
   content.append(option);
  });
  heading.focus({preventScroll:true});
  modal.scrollTop=0;
 }
 function play(index){
  const c=cases[index];
  modal.querySelector('#case').textContent=c.name+' · DEMO';
  if(!modal.open)modal.showModal();
  render(1,'Pesan masuk',c.message,'Apa langkah pertamamu?',c.actions,a=>{
   render(2,'Periksa buktinya',c.branch[a]+' '+c.source,c.question,c.proof,b=>{
    render(3,'Seberapa yakin kamu?',c.proof[b],'Nilai keyakinanmu terhadap bukti ini. Skor tidak terpengaruh.',
      ['Sangat ragu','Ragu','Cukup yakin','Yakin','Sangat yakin'],k=>{
       const score=Number(a===c.correct[0])+Number(b===c.correct[1]);
       const next=(index+1)%cases.length;
       const feedback=c.feedback[a]+' '+(b===c.correct[1] ? 'Buktimu tepat. ' : 'Coba tinjau buktinya lagi. ')+c.why;
       const tip=score===2 ? (k<2?'Kamu sudah memilih dengan tepat meski sempat ragu.':'Kamu berhasil menghubungkan tindakan dengan bukti.') : (k>=3?'Kamu cukup yakin. Coba periksa kembali alasanmu.':'Ulangi kasus dan bandingkan hasil keputusan lain.');
       render(4,'Skor '+score+'/2 · Keyakinan '+(k+1)+'/5',feedback,tip,['Ulangi simulasi','Lanjut ke '+cases[next].name],i=>play(i?next:index));
    });
   });
  });
 }
 document.querySelectorAll('[data-play]').forEach(button=>button.onclick=()=>{
  const value=button.dataset.play;
  const index=value==='mix' ? Math.floor(Math.random()*cases.length) : Number(value);
  play(index);
});

document.querySelectorAll('a[href="#misi"], a[href$="#misi"]').forEach(link=>{
  link.addEventListener('click',(event)=>{
    const target=document.getElementById('misi');
    if(!target) return;
    event.preventDefault();
    const behavior=window.matchMedia('(prefers-reduced-motion: reduce)').matches?'auto':'smooth';
    target.scrollIntoView({behavior, block:'start'});
    if(history.pushState) history.pushState(null,'','#misi');
  });
});
}
