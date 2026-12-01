(function(){
  var d=document,b=d.body,h=d.documentElement,W=window.DWA||{};
  window.onerror=function(m){window.__dwErr=(window.__dwErr||'')+m+'; '};

  // terjemahan judul menu (grup & item yang paling sering dipakai)
  var T={'Catalog':'Katalog','Configuration':'Konfigurasi','Localization':'Lokalisasi','Layout Modules':'Modul Tampilan','Customers':'Pelanggan','Reports':'Laporan','Modules':'Modul','Orders':'Pesanan','Locations & Taxes':'Lokasi & Pajak','Tools':'Alat','Payment':'Pembayaran',
    'Categories/Products':'Kategori & Produk','Products Attributes':'Atribut Produk','Manufacturers':'Produsen','Reviews':'Ulasan','Specials':'Diskon (Specials)','Products Expected':'Produk Segera Hadir','Testimonials':'Testimoni',
    'Administrators':'Administrator','Store Logo':'Logo Toko','Currencies':'Mata Uang','Languages':'Bahasa','Orders Status':'Status Pesanan','Customer Data':'Data Pelanggan',
    'Products Viewed':'Produk Dilihat','Products Purchased':'Produk Terjual','Customer Orders-Total':'Total Belanja Pelanggan','Who\'s Online':'Sedang Online','Send Email':'Kirim Email','Newsletter Manager':'Buletin',
    'Database Backup':'Cadangan Database','Server Info':'Info Server','Security Checks':'Cek Keamanan','Version Checker':'Cek Versi','Action Recorder':'Pencatat Aksi','Countries':'Negara','Zones':'Wilayah','Tax Zones':'Zona Pajak','Tax Classes':'Kelas Pajak','Tax Rates':'Tarif Pajak',
    'Payment':'Pembayaran','Shipping':'Pengiriman','Order Total':'Total Pesanan','Dashboard':'Dashboard','Header Tags':'Header Tags','Boxes':'Kotak Samping','Content':'Konten','Navigation Bar':'Bar Navigasi','Pages':'Halaman Info','Advert Manager':'Iklan'};
  var tr=function(s){s=(s||'').replace(/\s+/g,' ').trim();return T[s]||s};

  if(b.classList.contains('dwa-in')){
    // sidebar dari menu bawaan
    var nav=d.querySelector('nav.navbar');
    var cur=location.pathname.split('/').pop()||'index.php';
    var side=d.createElement('aside');side.className='dwa-side';
    var html='<a class="dwa-brand" href="'+W.home+'"><img src="'+W.logo+'" alt=""><span><b>BilRay</b><small>Panel Admin</small></span></a>'
      +'<a class="dwa-nav-top'+(cur==='index.php'?' on':'')+'" href="'+W.home+'"><i class="fas fa-chart-pie"></i>Dashboard</a>';
    var groups=nav?nav.querySelectorAll('.navbar-nav > li.dropdown'):[];
    groups.forEach(function(li,gi){
      var ic=li.querySelector('a.dropdown-toggle i'),label=tr(ic?ic.getAttribute('data-content'):li.textContent),icon=ic?ic.className.replace(/\bmr-1\b/,''):'fas fa-folder';
      var items=[].map.call(li.querySelectorAll('.dropdown-item'),function(a){var hr=a.getAttribute('href')||'#',u=new URL(hr,location.href),on=u.pathname===location.pathname;
        if(on){u.searchParams.forEach(function(v,k){if(k!=='ceid'&&new URLSearchParams(location.search).get(k)!==v)on=false})}return{h:hr,t:tr(a.textContent),on:on}});
      var open=items.some(function(x){return x.on});
      html+='<details class="dwa-group"'+(open?' open':'')+'><summary><i class="'+icon+'"></i><span>'+label+'</span><em class="fas fa-chevron-down"></em></summary><div>'
        +items.map(function(x){return '<a'+(x.on?' class="on"':'')+' href="'+x.h+'">'+x.t+'</a>'}).join('')+'</div></details>';
    });
    side.innerHTML=html+'<div class="dwa-side-foot"><div class="dwa-theme"><label for="dwa-theme-sel"><i class="fas fa-adjust"></i>Tema</label><select id="dwa-theme-sel" aria-label="Pilih tema"><option value="light">Terang</option><option value="dark">Gelap</option><option value="auto">Otomatis (ikut perangkat)</option></select></div><a href="'+W.shop+'" target="_blank" rel="noopener"><i class="fas fa-store"></i>Lihat toko</a><a href="'+W.logoff+'"><i class="fas fa-sign-out-alt"></i>Keluar</a></div>';
    b.insertBefore(side,b.firstChild);
    // satu grup terbuka sekaligus
    side.querySelectorAll('details').forEach(function(x){x.addEventListener('toggle',function(){if(x.open)side.querySelectorAll('details').forEach(function(y){if(y!==x)y.open=false})})});

    // bar atas
    var top=d.createElement('header');top.className='dwa-top';
    var title=(d.querySelector('#contentText h1')||{}).textContent||'';
    top.innerHTML='<button type="button" class="dwa-burger" aria-label="Menu"><i class="fas fa-bars"></i></button><div class="dwa-crumb">'+(cur==='index.php'?'Dashboard':tr(title.trim()))+'</div>'
      +'<div class="dwa-top-r"><button type="button" class="dwa-ico" id="dwa-theme" aria-label="Ganti tema"></button><a class="dwa-ico" href="'+W.shop+'" target="_blank" rel="noopener" title="Lihat toko"><i class="fas fa-store"></i></a><span class="dwa-user"><i class="fas fa-user"></i>'+W.user+'</span></div>';
    var wrap=d.querySelector('body > .container-fluid');if(wrap){wrap.classList.add('dwa-main');wrap.parentNode.insertBefore(top,wrap)}
    top.querySelector('.dwa-burger').onclick=function(){b.classList.toggle('dwa-side-open')};

    // dashboard baru
    var tpl=d.getElementById('dwa-dashboard'),ct=d.getElementById('contentText');
    if(tpl&&ct){[].forEach.call(ct.children,function(c){c.classList.add('dwa-old')});ct.insertBefore(tpl.content.cloneNode(true),ct.firstChild)}

    // tabel bawaan: bungkus agar bisa digulir & bergaya kartu
    d.querySelectorAll('#contentText table.table').forEach(function(t){if(!t.closest('.dwa-dash')&&!t.parentNode.classList.contains('table-responsive')){var w2=d.createElement('div');w2.className='table-responsive dwa-tablebox';t.parentNode.insertBefore(w2,t);w2.appendChild(t)}});
  }

  // tombol: hapus = merah, tambah/baru = tinta
  d.querySelectorAll('.dwa .btn-danger').forEach(function(x){if(/delete|hapus|remove|uninstall/i.test(x.textContent))x.classList.add('dwa-del');else x.classList.add('dwa-add')});

  // halaman login admin
  if(b.classList.contains('dwa-p-login')&&!b.classList.contains('dwa-in')){
    var card=d.querySelector('.card,form[name=login]');
    var hd=d.createElement('div');hd.className='dwa-login-head';hd.innerHTML='<img src="'+W.logo+'" alt=""><h1>Panel Admin</h1><p>BilRay Atelier</p>';
    var box=d.querySelector('.card')||d.querySelector('form[name=login]');if(box)box.parentNode.insertBefore(hd,box);
    d.querySelectorAll('input[name=username]').forEach(function(i){i.placeholder='Nama pengguna'});d.querySelectorAll('input[name=password]').forEach(function(i){i.placeholder='Kata sandi'});
    d.querySelectorAll('form[name=login] button').forEach(function(x){x.innerHTML='Masuk'});
  }

  // tema terang / gelap / otomatis
  var tb=d.getElementById('dwa-theme'),sel=d.getElementById('dwa-theme-sel'),mq=window.matchMedia?matchMedia('(prefers-color-scheme: dark)'):null;
  function pref(){try{return localStorage.getItem('dw-admin-theme')||'auto'}catch(e){return 'auto'}}
  function isDark(p){return p==='dark'||(p==='auto'&&!!mq&&mq.matches)}
  function paint(){var dk=h.classList.contains('dark');if(tb)tb.innerHTML='<i class="fas fa-'+(dk?'sun':'moon')+'"></i>';if(sel&&sel.value!==pref())sel.value=pref()}
  function apply(p,animate){
    var dk=isDark(p);
    if(animate){h.classList.add('dwa-theming');clearTimeout(apply.t);apply.t=setTimeout(function(){h.classList.remove('dwa-theming')},400)}
    h.classList.toggle('dark',dk);h.style.colorScheme=dk?'dark':'light';
    paint();
  }
  function save(p){try{localStorage.setItem('dw-admin-theme',p)}catch(e){}apply(p,true)}
  apply(pref(),false);
  if(sel)sel.onchange=function(){save(sel.value)};
  if(tb)tb.onclick=function(){save(h.classList.contains('dark')?'light':'dark')};
  if(mq){var onmq=function(){if(pref()==='auto')apply('auto',true)};if(mq.addEventListener)mq.addEventListener('change',onmq);else if(mq.addListener)mq.addListener(onmq)}
  window.addEventListener('storage',function(e){if(e.key==='dw-admin-theme')apply(pref(),true)});
})();
