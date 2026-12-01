(function(){
  var h=document.documentElement,b=document.getElementById('dw-theme'),menu=document.getElementById('dw-thememenu'),mq=window.matchMedia?matchMedia('(prefers-color-scheme: dark)'):null;
  // tema terang / gelap / otomatis (dropdown); semua warna mengikuti kelas .dark pada <html>
  function pref(){try{return localStorage.getItem('dw-theme')||'auto'}catch(e){return 'auto'}}
  function isDark(p){return p==='dark'||(p==='auto'&&!!mq&&mq.matches)}
  function l(){var p=pref(),dk=h.classList.contains('dark');
    b.innerHTML='<i class="fas fa-'+(p==='auto'?'adjust':(dk?'moon':'sun'))+'"></i>';
    b.title='Tema: '+({light:'Terang',dark:'Gelap',auto:'Otomatis'}[p]);
    if(menu)[].forEach.call(menu.querySelectorAll('button'),function(x){var on=x.getAttribute('data-t')===p;x.classList.toggle('on',on);x.setAttribute('aria-checked',on?'true':'false')})}
  function applyTheme(p,animate){var dk=isDark(p);
    if(animate){h.classList.add('dw-theming');clearTimeout(applyTheme.t);applyTheme.t=setTimeout(function(){h.classList.remove('dw-theming')},400)}
    h.classList.toggle('dark',dk);h.style.colorScheme=dk?'dark':'light';l()}
  function setMenu(open){if(!menu)return;menu.hidden=!open;b.setAttribute('aria-expanded',open?'true':'false')}
  applyTheme(pref(),false);
  // cari & menu di header
  var st=document.getElementById('dw-search-toggle'),sb=document.getElementById('dw-searchbar');
  if(st&&sb)st.onclick=function(){sb.classList.toggle('open');if(sb.classList.contains('open'))sb.querySelector('input').focus()};
  var mt=document.getElementById('dw-menu-toggle'),cn=document.getElementById('dw-catnav');
  if(mt&&cn)mt.onclick=function(){cn.classList.toggle('open');mt.innerHTML='<i class="fas fa-'+(cn.classList.contains('open')?'times':'bars')+'"></i>'};
  b.onclick=function(e){e.stopPropagation();setMenu(menu.hidden)};
  if(menu){menu.onclick=function(e){var x=e.target.closest('button[data-t]');if(!x)return;var p=x.getAttribute('data-t');try{localStorage.setItem('dw-theme',p)}catch(er){}applyTheme(p,true);setMenu(false);b.focus()}}
  document.addEventListener('click',function(e){if(menu&&!menu.hidden&&!e.target.closest('#dw-themebox'))setMenu(false)});
  document.addEventListener('keydown',function(e){if(e.key==='Escape'&&menu&&!menu.hidden){setMenu(false);b.focus()}});
  if(mq){var onmq=function(){if(pref()==='auto')applyTheme('auto',true)};if(mq.addEventListener)mq.addEventListener('change',onmq);else if(mq.addListener)mq.addListener(onmq)}
  window.addEventListener('storage',function(e){if(e.key==='dw-theme')applyTheme(pref(),true)});

  // Favorit (disimpan di browser)
  function get(){try{return JSON.parse(localStorage.getItem('dw-fav')||'[]')}catch(e){return[]}}
  function set(a){try{localStorage.setItem('dw-fav',JSON.stringify(a))}catch(e){}count()}
  function count(){var n=get().length;[document.getElementById('dw-fav-count'),document.querySelector('.dw-bottomnav a[href="wishlist.php"] b')].forEach(function(c){if(c){c.textContent=n||'';c.style.display=n?'':'none'}})}
  function has(id){return get().some(function(x){return x.id==id})}
  function toggle(item){var a=get(),i=a.findIndex(function(x){return x.id==item.id});if(i>-1)a.splice(i,1);else a.push(item);set(a);return i===-1}
  function heart(btn,on){btn.classList.toggle('on',on);btn.innerHTML='<i class="'+(on?'fas':'far')+' fa-heart"></i>'}
  function itemFrom(card){
    var t=card.querySelector('.dw-card-title,.card-title,.card-title a,h5,h4');
    var im=card.querySelector('img'),pr=card.querySelector('.dw-price,.productPrice,.card-text,.h6');
    var a=card.matches('a')?card:card.querySelector('a[href*="products_id="]');
    var m=a&&a.href.match(/products_id=(\d+)/);if(!m)return null;
    return{id:m[1],title:(t?t.textContent:'').trim(),img:im?im.getAttribute('src'):'',price:(pr?pr.textContent:'').trim().split('\n')[0],href:'product_info.php?products_id='+m[1]};
  }
  function attach(card){
    if(card.querySelector('.dw-heart'))return;var it=itemFrom(card);if(!it)return;
    var host=card.querySelector('.dw-card-img')||card.querySelector('.card-img-top')&&card.querySelector('.card-img-top').parentNode||card;
    if(getComputedStyle(host).position==='static')host.style.position='relative';
    var bt=document.createElement('button');bt.type='button';bt.className='dw-heart';bt.setAttribute('aria-label','Favorit');heart(bt,has(it.id));
    bt.onclick=function(e){e.preventDefault();e.stopPropagation();heart(bt,toggle(it))};host.appendChild(bt);
    if(card.classList.contains('dw-card')&&card.querySelector('.dw-card-img')){
      var qb=document.createElement('button');qb.type='button';qb.className='dw-qv-btn';qb.textContent='Lihat cepat';qb.setAttribute('aria-label','Lihat cepat: '+it.title);
      qb.onclick=function(e){e.preventDefault();e.stopPropagation();quick(card.getAttribute('href'),qb)};card.querySelector('.dw-card-img').appendChild(qb);
    }
  }
  // Lihat cepat: ambil halaman produk, tampilkan foto, harga, pilihan & tombol beli di jendela
  function quick(href,from){
    var ov=document.createElement('div');ov.className='dw-qv';ov.setAttribute('role','dialog');ov.setAttribute('aria-modal','true');ov.setAttribute('aria-label','Lihat cepat');
    ov.innerHTML='<div class="dw-qv-box"><button type="button" class="dw-qv-x" aria-label="Tutup"><i class="fas fa-times"></i></button><div class="dw-qv-load"><span></span></div></div>';
    document.body.appendChild(ov);document.body.classList.add('dw-qv-open');
    var box=ov.querySelector('.dw-qv-box'),x=ov.querySelector('.dw-qv-x');
    function close(){ov.classList.remove('in');document.body.classList.remove('dw-qv-open');document.removeEventListener('keydown',key);setTimeout(function(){ov.remove()},200);if(from)from.focus()}
    function key(e){if(e.key==='Escape')close();if(e.key==='Tab'){var f=[].filter.call(box.querySelectorAll('a,button,select,input:not([type=hidden]),textarea'),function(n){return !n.disabled&&n.offsetParent});if(!f.length)return;
      if(e.shiftKey&&document.activeElement===f[0]){e.preventDefault();f[f.length-1].focus()}else if(!e.shiftKey&&document.activeElement===f[f.length-1]){e.preventDefault();f[0].focus()}}}
    ov.addEventListener('click',function(e){if(e.target===ov)close()});x.onclick=close;document.addEventListener('keydown',key);
    requestAnimationFrame(function(){ov.classList.add('in')});x.focus();
    fetch(href,{credentials:'same-origin'}).then(function(r){if(!r.ok)throw 0;return r.text()}).then(function(html){
      var d=new DOMParser().parseFromString(html,'text/html'),f=d.querySelector('form[name="cart_quantity"]'),buy=f&&f.querySelector('.btn-buy');
      if(!f||!buy)throw 0;
      var t=((f.querySelector('.cm-pi-name h1')||{}).textContent||'').trim(),pr=f.querySelector('.cm-pi-price h2'),im=f.querySelector('.pi-gallery img'),ds=f.querySelector('.cm-pi-description .description');
      var id=buy.dataset.productId,q=buy.dataset.inStock,cat=(window.DW_CAT||{})[id],opt=f.querySelector('.pi-options-attributes');
      var txt=ds?ds.textContent.replace(/\s+/g,' ').trim():'';if(txt.length>220)txt=txt.slice(0,217).replace(/\s\S*$/,'')+'…';
      var stock=q==null?'':(+q<=0?'<p class="dw-pi-stock out"><i class="fas fa-times-circle"></i> Stok habis'+(STK.allow?', tetap bisa dipesan':'')+'</p>':(+q<=STK.low?'<p class="dw-pi-stock"><i class="fas fa-fire"></i> Sisa '+(+q)+'</p>':''));
      box.innerHTML='<button type="button" class="dw-qv-x" aria-label="Tutup"><i class="fas fa-times"></i></button><div class="dw-qv-img">'+(im?'<img src="'+esc(im.getAttribute('src'))+'" alt="'+esc(t)+'">':'')+'</div>'
        +'<div class="dw-qv-main">'+(cat?'<span class="dw-eyebrow">'+esc(cat)+'</span>':'')+'<h2 id="dw-qv-t">'+esc(t)+'</h2><div class="dw-qv-price"></div>'+stock+(txt?'<p class="dw-qv-desc">'+esc(txt)+'</p>':'')
        +'<form class="dw-qv-form" method="post"><div class="dw-qv-opts"></div><button type="submit" class="btn btn-success btn-block btn-lg"><i class="fas fa-shopping-bag"></i> Tambah ke Keranjang</button></form>'
        +'<a class="dw-link" href="'+esc(href)+'">Lihat detail produk <i class="fas fa-arrow-right"></i></a></div>';
      ov.setAttribute('aria-labelledby','dw-qv-t');ov.removeAttribute('aria-label');
      if(pr)box.querySelector('.dw-qv-price').innerHTML=pr.innerHTML;
      var form=box.querySelector('form');form.action=f.getAttribute('action');
      if(opt){opt=document.importNode(opt,true);var oh=opt.querySelector('h6');if(oh)oh.remove();opt.querySelectorAll('[id]').forEach(function(n){var o=n.id;n.id='qv-'+o;var l=opt.querySelector('label[for="'+o+'"]');if(l)l.htmlFor=n.id});opt.querySelectorAll('.form-control-feedback').forEach(function(n){n.remove()});box.querySelector('.dw-qv-opts').appendChild(opt)}
      f.querySelectorAll('input[type=hidden]').forEach(function(h){form.appendChild(document.importNode(h,true))});
      var sb=form.querySelector('[type=submit]');if(q!=null&&+q<=0&&!STK.allow){sb.disabled=true;sb.textContent='Stok habis'}
      box.querySelector('.dw-qv-x').onclick=close;
      form.onsubmit=function(e){e.preventDefault();if(!form.reportValidity())return;sb.disabled=true;sb.innerHTML='Menambahkan…';
        fetch(form.action,{method:'POST',body:new FormData(form),credentials:'same-origin'}).then(function(r){if(!r.ok)throw 0;
          var m=box.querySelector('.dw-qv-main');m.innerHTML='<div class="dw-qv-done"><i class="fas fa-check"></i><h2 id="dw-qv-t">Masuk ke keranjang</h2><p>'+esc(t)+' sudah ditambahkan.</p><a class="btn btn-success btn-block btn-lg" href="shopping_cart.php">Lihat keranjang</a><button type="button" class="btn btn-light btn-block btn-lg">Lanjut belanja</button></div>';
          m.querySelector('button').onclick=close;m.querySelector('a').focus();
        }).catch(function(){form.onsubmit=null;form.submit()})};
      var first=box.querySelector('select,.dw-qv-form [type=submit]');(first||box.querySelector('.dw-qv-x')).focus();
    }).catch(function(){location.href=href});
  }
  // halaman produk: zoom ikut kursor (desktop), ketuk/klik untuk layar penuh (lightbox bawaan)
  (function(){
    var lb=document.querySelector('.pi-gallery a.lb'),img=lb&&lb.querySelector('img');if(!img)return;
    var fine=window.matchMedia&&matchMedia('(hover:hover) and (pointer:fine)').matches;
    lb.classList.add('dw-zoom');lb.setAttribute('aria-label','Lihat foto layar penuh');
    var hint=document.createElement('span');hint.className='dw-zoom-hint';hint.innerHTML='<i class="fas fa-search-plus"></i> '+(fine?'Arahkan untuk zoom · klik untuk layar penuh':'Ketuk untuk layar penuh');lb.appendChild(hint);
    if(fine){
      lb.addEventListener('mousemove',function(e){var r=lb.getBoundingClientRect();img.style.transformOrigin=((e.clientX-r.left)/r.width*100)+'% '+((e.clientY-r.top)/r.height*100)+'%';lb.classList.add('on')});
      lb.addEventListener('mouseleave',function(){lb.classList.remove('on')});
    }
    function lbx(){var m=document.getElementById('lightbox');if(m){m.classList.add('dw-lightbox');if(m.querySelectorAll('.carousel-item').length<2)m.classList.add('single')}}
    if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',lbx);else lbx();lb.addEventListener('click',lbx);
  })();
  function esc(s){var d=document.createElement('div');d.textContent=s==null?'':s;return d.innerHTML.replace(/"/g,'&quot;')}
  function num(s){return parseInt(String(s).replace(/[^\d]/g,''),10)||0}
  var STK=window.DW_STOCK||{low:5,allow:true};
  function stockBadge(q){if(q==null||q==='')return '';q=+q;return q<=0?'<span class="dw-stock out">Stok habis</span>':(q<=STK.low?'<span class="dw-stock">Sisa '+q+'</span>':'')}
  var cls=document.body.classList,qs0=new URLSearchParams(location.search);

  // daftar produk bawaan Phoenix (kategori, merek, promo, terbaru, hasil cari) -> kartu BilRay Atelier
  var pcs=[].slice.call(document.querySelectorAll('#bodyContent .card.is-product')),maxOff=0;
  pcs.map(function(c){return c.closest('.row')}).filter(function(r,i,a){return r&&a.indexOf(r)===i}).forEach(function(row){
    var grid=document.createElement('div');grid.className='dw-grid dw-listing';
    row.querySelectorAll('.card.is-product').forEach(function(c){
      var a=c.querySelector('a[href*="products_id="]'),im=c.querySelector('img'),t=c.querySelector('.card-title'),sub=c.querySelector('.card-subtitle,.card-text'),buy=c.querySelector('.btn-buy');
      var id=a&&(a.href.match(/products_id=(\d+)/)||[])[1];if(!id)return;
      var del=sub&&sub.querySelector('del'),now=sub&&sub.querySelector('.text-danger'),price,badge='';
      if(del&&now){var o=num(del.textContent),n=num(now.textContent),off=o?Math.round((1-n/o)*100):0;if(off>maxOff)maxOff=off;
        price='<span class="dw-price">'+esc(now.textContent.replace(/^\s*kini\s*/i,'').trim())+'</span> <s class="dw-old">'+esc(del.textContent.trim())+'</s>';if(off)badge='<span class="dw-badge">-'+off+'%</span>'}
      else price='<span class="dw-price">'+esc(sub?sub.textContent.trim():'')+'</span>';
      var cat=(window.DW_CAT||{})[id],el=document.createElement('a');
      el.className='dw-card';el.href=a.getAttribute('href');el.dataset.id=id;if(buy&&buy.dataset.inStock!=null)el.dataset.stock=buy.dataset.inStock;
      el.innerHTML='<div class="dw-card-img"><img loading="lazy" src="'+esc(im?im.getAttribute('src'):'')+'" alt="'+esc(im?im.alt:'')+'">'+badge+stockBadge(el.dataset.stock)+'</div><div class="dw-card-body">'+(cat?'<span class="dw-card-eyebrow">'+esc(cat)+'</span>':'')+'<p class="dw-card-title">'+esc(t?t.textContent.trim():'')+'</p><p class="dw-card-price">'+price+'</p></div>';
      grid.appendChild(el);
    });
    row.parentNode.replaceChild(grid,row);
  });

  // jumlah produk dari teks "Menampilkan 1 sampai 20 (dari 42 produk)", lalu navigasi halaman yang rapi
  var total=null;
  document.querySelectorAll('#bodyContent .pagination').forEach(function(pg){
    var row=pg.closest('.row')||pg.parentNode,st=row.querySelectorAll('strong');
    if(st.length>=3){total=num(st[2].textContent);var from=num(st[0].textContent),to=num(st[1].textContent)}
    var pages=pg.querySelectorAll('.page-item:not(:first-child):not(:last-child)').length;
    var box=document.createElement('div');box.className='dw-pager';
    if(pages>1){pg.classList.remove('pagination-lg','justify-content-end');box.appendChild(pg);
      if(st.length>=3){var cap=document.createElement('p');cap.textContent='Menampilkan '+from+'–'+to+' dari '+total+' produk';box.appendChild(cap)}}
    row.parentNode.replaceChild(box,row);
  });

  // bar atas daftar: jumlah produk + pilihan urutan
  document.querySelectorAll('#bodyContent .alert-filters').forEach(function(f){
    var items=f.querySelectorAll('.dropdown-menu a.dropdown-item'),cur=qs0.get('sort')||'',opts='';
    var names={nama:['Nama A–Z','Nama Z–A'],harga:['Harga terendah','Harga tertinggi'],produsen:['Merek A–Z','Merek Z–A'],model:['Model A–Z','Model Z–A'],tanggal:['Terlama','Terbaru'],terlaris:[null,'Terlaris']};
    items.forEach(function(it){
      var m=it.href.match(/sort=(\d+)[ad]/);if(!m)return;var lb=it.textContent.trim(),key=Object.keys(names).filter(function(k){return lb.toLowerCase().indexOf(k)>-1})[0];
      var pair=key?names[key]:[lb+' (naik)',lb+' (turun)'];
      ['a','d'].forEach(function(dir,i){if(!pair[i])return;var u=new URL(it.href);u.searchParams.set('sort',m[1]+dir);u.searchParams.delete('page');
        opts+='<option value="'+esc(u.href)+'"'+(cur===m[1]+dir?' selected':'')+'>'+esc(pair[i])+'</option>'})});
    var n=total!=null?total:document.querySelectorAll('#bodyContent .dw-card').length;
    var bar=document.createElement('div');bar.className='dw-toolbar dw-list-bar';
    bar.innerHTML='<span class="dw-list-count">'+n+' produk</span>'+(opts?'<div class="dw-sort"><label for="dw-urut">Urutkan</label><select id="dw-urut">'+(cur?'':'<option value="" selected>Pilihan kami</option>')+opts+'</select></div>':'');
    var sel=bar.querySelector('select');if(sel)sel.onchange=function(){if(sel.value)location.href=sel.value};
    f.parentNode.replaceChild(bar,f);if(total==null)total=n;
  });

  // header halaman daftar: eyebrow + judul + keterangan, seperti katalog
  var h1=document.querySelector('#bodyContent h1'),hero=null,nShown=total!=null?total:document.querySelectorAll('#bodyContent .dw-card').length;
  if(h1&&!document.querySelector('.dw-cat-hero')){
    var title=h1.textContent.trim(),kw=(qs0.get('keywords')||'').trim();
    if(cls.contains('dw-p-specials'))hero=['Promo','Harga spesial',nShown?nShown+' produk sedang diskon'+(maxOff?', hemat hingga '+maxOff+'%':'')+'. Berlaku selama masa promo dan persediaan masih ada.':'Belum ada promo saat ini. Nantikan penawaran berikutnya.'];
    else if(cls.contains('dw-p-products_new'))hero=['Koleksi','Produk terbaru',nShown+' produk terbaru di BilRay Atelier.'];
    else if(cls.contains('dw-p-advanced_search_result'))hero=['Pencarian',kw&&kw!=='%'?'Hasil untuk “'+kw+'”':'Hasil pencarian',(nShown?nShown+' produk ditemukan. ':'')+'<a href="advanced_search.php">Ubah pencarian</a> · <a href="semua_produk.php">Lihat semua produk</a>',true];
    else if(cls.contains('dw-p-index')&&qs0.get('manufacturers_id')){var md=document.querySelector('.cm-ip-category-manufacturer-description');hero=['Merek',title,(md?esc(md.textContent.trim())+' ':'')+nShown+' produk tersedia.',true];if(md)md.classList.add('dw-hide')}
    else if(cls.contains('dw-p-index')&&qs0.get('cPath')){var cd=document.querySelector('.cm-ip-category-manufacturer-description');hero=['Kategori',title,(cd?esc(cd.textContent.trim())+' ':'')+nShown+' produk di kategori ini. <a href="semua_produk.php">Lihat semua kategori</a>',true];if(cd)cd.classList.add('dw-hide')}
    if(hero){var hd=document.createElement('div');hd.className='dw-cat-hero';
      hd.innerHTML='<span class="dw-eyebrow">'+esc(hero[0])+'</span><h1>'+esc(hero[1])+'</h1><p>'+(hero[3]?hero[2]:esc(hero[2]))+'</p>';
      var tc=h1.closest('.cm-ip-title,.cm-t-title')||h1;tc.parentNode.insertBefore(hd,tc);tc.classList.add('dw-hide');if(tc===h1)h1.style.display='none'}
  }

  // tampilan kosong yang ramah
  var empty=[
    ['dw-p-shopping_cart','.cm-sc-no-products','fas fa-shopping-bag','Keranjang masih kosong','Yuk pilih tas favorit Anda.','semua_produk.php','Mulai belanja'],
    ['dw-p-testimonials','.alert-info','far fa-comment-dots','Belum ada testimoni','Testimoni dari pembeli akan tampil di sini setelah mereka berbagi pengalaman.','semua_produk.php','Lihat produk'],
    ['dw-p-advanced_search_result','.contentText .alert-info','fas fa-search','Produk tidak ditemukan','Coba kata lain yang lebih umum, misalnya “tote” atau “ransel”.','semua_produk.php','Lihat semua produk'],
    ['dw-p-specials','.contentText .alert-info','fas fa-tag','Belum ada promo','Nantikan penawaran spesial berikutnya.','semua_produk.php','Lihat semua produk'],
    ['dw-p-products_new','.contentText .alert-info','far fa-star','Belum ada produk baru','Produk baru akan tampil di sini.','semua_produk.php','Lihat semua produk'],
    ['dw-p-account_history','.alert-info','fas fa-receipt','Belum ada pesanan','Pesanan Anda akan tercatat di sini setelah checkout.','semua_produk.php','Mulai belanja'],
    ['dw-p-index','.cm-ip-product-listing .alert-info','fas fa-box-open','Belum ada produk','Kategori ini sedang disiapkan.','semua_produk.php','Lihat semua produk']
  ];
  empty.forEach(function(e){
    if(!cls.contains(e[0]))return;var el=document.querySelector('#bodyContent '+e[1]);if(!el||el.closest('form'))return;
    var box=document.createElement('div');box.className='dw-empty-state';
    box.innerHTML='<i class="'+e[2]+'"></i><h2>'+e[3]+'</h2><p>'+e[4]+'</p><a class="dw-btn" href="'+e[5]+'">'+e[6]+'</a>';
    el.parentNode.replaceChild(box,el);
    var bs=box.parentNode.parentNode.querySelectorAll('.buttonSet,.text-right');bs.forEach(function(x){if(!x.contains(box))x.classList.add('dw-hide')});
  });

  document.querySelectorAll('.dw-card,.card').forEach(attach);
  // halaman masuk & daftar: kartu terbelah (formulir kiri, foto kanan)
  function authShell(o){
    var body=document.getElementById('bodyContent');if(!body||document.querySelector('.dw-auth'))return null;
    var msgs=[].slice.call(body.querySelectorAll('.alert-danger,.alert-success,.alert-info:not(.dw-keep)')).filter(function(a){return !a.closest('form')&&!a.closest('.cm-login-form,.cm-create-account-link,.cm-forgot-password')&&/alert-danger|alert-success/.test(a.className)});
    var w=document.createElement('div');w.className='dw-auth';
    w.innerHTML='<div class="dw-auth-box"><div class="dw-auth-main"><div class="dw-auth-head"><img class="dw-auth-logo" src="images/bilray-mark.svg" alt="BilRay Atelier"><h1>'+o.title+'</h1><p>'+o.sub+'</p></div><div class="dw-auth-msgs"></div><div class="dw-auth-slot"></div><p class="dw-auth-alt">'+o.alt+'</p></div>'
      +'<div class="dw-auth-art" style="background-image:url('+o.img+')"><div class="dw-auth-quote"><p>'+o.quote+'</p><span>BilRay Atelier</span></div></div></div>'
      +'<p class="dw-auth-terms">Dengan melanjutkan, Anda menyetujui <a href="conditions.php">Syarat &amp; Ketentuan</a> dan <a href="privacy.php">Kebijakan Privasi</a> kami.</p>';
    msgs.forEach(function(m){w.querySelector('.dw-auth-msgs').appendChild(m)});
    w.querySelector('.dw-auth-slot').appendChild(o.form);
    [].slice.call(body.children).forEach(function(c){c.classList.add('dw-hide')});
    body.insertBefore(w,body.firstChild);document.body.classList.add('dw-auth-page');
    return w;
  }
  var lf=document.querySelector('form[name=login]');
  if(lf){
    var reg=document.querySelector('.cm-create-account-link a.btn'),fp=document.querySelector('.cm-forgot-password a');
    var w=authShell({form:lf,title:'Selamat datang kembali',sub:'Masuk ke akun BilRay Atelier Anda',img:'images/bilray/hero-tote.svg',
      quote:'Tas yang tepat membuat hari terasa lebih ringan.',
      alt:'Belum punya akun? <a href="'+(reg?reg.getAttribute('href'):'create_account.php')+'">Daftar sekarang</a>'});
    if(w&&fp){var pw=lf.querySelector('input[type=password]'),lb=pw&&lf.querySelector('label[for="'+pw.id+'"]');
      if(lb){var x=document.createElement('a');x.className='dw-forgot-link';x.href=fp.getAttribute('href');x.textContent='Lupa kata sandi?';lb.parentNode.classList.add('dw-has-aside');lb.appendChild(x)}}
    if(w){var bt=lf.querySelector('button[type=submit]');if(bt)bt.innerHTML='Masuk'}
  }
  var cf=document.querySelector('form[name=create_account]');
  if(cf){
    var lg=document.querySelector('#bodyContent .alert-warning a');
    var w2=authShell({form:cf,title:'Buat akun baru',sub:'Daftar untuk checkout lebih cepat dan memantau pesanan Anda.',img:'images/bilray/hero-sling.svg',
      quote:'Tas yang rapi, kuat, dan enak dipakai setiap hari.',
      alt:'Sudah punya akun? <a href="'+(lg?lg.getAttribute('href'):'login.php')+'">Masuk</a>'});
    if(w2){w2.classList.add('dw-auth-wide');var b2=cf.querySelector('button[type=submit]');if(b2)b2.innerHTML='Buat akun'}
  }
  var pf=document.querySelector('form[name=password_forgotten]');
  if(pf){var w3=authShell({form:pf,title:'Lupa kata sandi?',sub:'Masukkan email akun Anda, kami kirim tautan untuk mengatur ulang.',img:'images/dwellco/taplak-meja-linen.jpg',
    quote:'Tenang, akun Anda aman bersama kami.',alt:'Ingat kata sandi? <a href="login.php">Masuk</a>'});
    if(w3){pf.querySelectorAll('.alert').forEach(function(a){a.classList.add('dw-hide')})}}
  // halaman produk: judul, harga, pilihan, tombol & deskripsi di kolom kanan
  var right=document.querySelector('.cm-pi-modular .col-sm-5');
  if(right&&!right.querySelector('.dw-pi-head')){
    var head=document.createElement('div');head.className='dw-pi-head';
    ['.cm-pi-name h1','.cm-pi-review-stars > *','.cm-pi-price h2'].forEach(function(q){document.querySelectorAll(q).forEach(function(el){head.appendChild(el)})});
    ['.cm-pi-name','.cm-pi-price','.cm-pi-review-stars'].forEach(function(q){var e=document.querySelector(q);if(e)e.style.display='none'});
    var box=document.createElement('div');box.className='dw-pi-box';
    box.appendChild(head);while(right.firstChild)box.appendChild(right.firstChild);right.appendChild(box);
    var buy=box.querySelector('.btn-buy');
    if(buy){
      var t=(head.querySelector('h1')||{}).textContent||'',pr=head.querySelector('.productPrice'),im=document.querySelector('.pi-gallery img');
      var it={id:buy.dataset.productId,title:t.trim(),img:im?im.getAttribute('src'):'',price:pr?pr.textContent.trim():'',href:'product_info.php?products_id='+buy.dataset.productId};
      var fav=document.createElement('button');fav.type='button';fav.className='btn btn-light btn-block btn-lg dw-fav-btn';
      var paint=function(){var on=has(it.id);fav.innerHTML='<i class="'+(on?'fas':'far')+' fa-heart"></i> '+(on?'Tersimpan di Favorit':'Simpan ke Favorit');fav.classList.toggle('on',on)};
      fav.onclick=function(){toggle(it);paint()};paint();buy.parentNode.appendChild(fav);
    }
    var cats=[].filter.call(document.querySelectorAll('.breadcrumb-item a'),function(a){return /cPath=/.test(a.href)});if(cats.length){var lc=cats[cats.length-1],eb=document.createElement('a');eb.className='dw-eyebrow';eb.href=lc.href;eb.textContent=lc.textContent;head.insertBefore(eb,head.firstChild)}
    var pro=document.createElement('ul');pro.className='dw-pi-promise';pro.innerHTML='<li><i class="fas fa-hand-holding-usd"></i> Bayar di tempat (COD)</li><li><i class="fas fa-truck"></i> '+(window.DW_SHIP?'Gratis ongkir belanja min. Rp '+window.DW_SHIP.over.toLocaleString('id-ID'):'Ongkir tetap Rp 20.000')+'</li><li><i class="fab fa-whatsapp"></i> Tanya produk via WhatsApp</li>';
    var bb=box.querySelector('.pi-buy-button');if(bb)bb.parentNode.insertBefore(pro,bb.nextSibling);
    var desc=document.querySelector('.cm-pi-description');if(desc){desc.className='dw-pi-desc';var dh=document.createElement('h3');dh.textContent='Deskripsi';desc.insertBefore(dh,desc.firstChild);box.appendChild(desc)}
  }
  // halaman produk: stok tipis, baris ulasan, catat "terakhir dilihat"
  var piBuy=document.querySelector('.dw-pi-box .btn-buy'),piHead=document.querySelector('.dw-pi-head');
  if(piBuy&&piHead){
    var q=+piBuy.dataset.inStock,h2=piHead.querySelector('h2');
    if(!isNaN(q)&&(q<=0||q<=STK.low)){var sl=document.createElement('p');sl.className='dw-pi-stock'+(q<=0?' out':'');
      sl.innerHTML=q<=0?'<i class="fas fa-times-circle"></i> Stok habis'+(STK.allow?', tetap bisa dipesan dan dikirim setelah stok tersedia':''):'<i class="fas fa-fire"></i> Sisa '+q+', segera pesan sebelum kehabisan';
      if(h2)h2.parentNode.insertBefore(sl,h2.nextSibling);
      if(q<=0&&!STK.allow){piBuy.disabled=true;piBuy.innerHTML='Stok habis'}}
    // ulasan: sembunyikan "0 Ulasan", ganti dengan tautan kecil di bawah deskripsi
    var rv=[].filter.call(piHead.querySelectorAll('li.list-inline-item'),function(li){return /^\s*0\s/.test(li.textContent)})[0];
    if(rv){var wr=piHead.querySelector('a[href*="reviews/write"]'),ul=rv.closest('ul');if(ul)ul.classList.add('dw-hide');
      var dsc=document.querySelector('.dw-pi-desc');if(wr&&dsc){var wl=document.createElement('p');wl.className='dw-pi-review';wl.innerHTML='Sudah pernah memakai produk ini? <a href="'+esc(wr.getAttribute('href'))+'">Tulis ulasan</a>';dsc.appendChild(wl)}}
    var del0=h2&&h2.querySelector('del'),now0=h2&&(h2.querySelector('.productSpecialPrice')||h2.querySelector('.productPrice')||h2);
    var img0=document.querySelector('.pi-gallery img,.cm-pi-modular img');
    var me={id:piBuy.dataset.productId,title:((piHead.querySelector('h1')||{}).textContent||'').trim(),img:img0?img0.getAttribute('src'):'',price:now0?now0.textContent.trim():'',old:del0?del0.textContent.trim():'',href:'product_info.php?products_id='+piBuy.dataset.productId};
    try{var rc=JSON.parse(localStorage.getItem('dw-recent')||'[]').filter(function(x){return x&&x.id!=me.id});rc.unshift(me);localStorage.setItem('dw-recent',JSON.stringify(rc.slice(0,8)))}catch(e){}
  }
  // "Terakhir Anda lihat" di halaman produk dan keranjang (produk nonaktif tidak ditampilkan)
  if(cls.contains('dw-p-product_info')||cls.contains('dw-p-shopping_cart')){
    var seen=[];try{seen=JSON.parse(localStorage.getItem('dw-recent')||'[]')}catch(e){}
    var curId=piBuy?piBuy.dataset.productId:null;
    seen=seen.filter(function(x){return x&&x.id!=curId&&(!window.DW_CAT||window.DW_CAT[x.id])}).slice(0,8);
    if(seen.length){var sec=document.createElement('section');sec.className='dw-section dw-recent';
      sec.innerHTML='<div class="dw-sec-head"><div><span class="dw-eyebrow">Riwayat</span><h2>Terakhir Anda lihat</h2></div></div><div class="dw-rail">'+seen.map(function(x){
        return '<a class="dw-card" href="'+esc(x.href)+'" data-id="'+esc(x.id)+'"><div class="dw-card-img"><img loading="lazy" src="'+esc(x.img)+'" alt=""></div><div class="dw-card-body">'+(window.DW_CAT&&window.DW_CAT[x.id]?'<span class="dw-card-eyebrow">'+esc(window.DW_CAT[x.id])+'</span>':'')+'<p class="dw-card-title">'+esc(x.title)+'</p><p class="dw-card-price"><span class="dw-price">'+esc(x.price)+'</span>'+(x.old?' <s class="dw-old">'+esc(x.old)+'</s>':'')+'</p></div></a>'}).join('')+'</div>';
      var anchor=document.querySelector('.dw-related')||document.querySelector('.dw-ticker');
      if(anchor){if(anchor.classList.contains('dw-related'))anchor.parentNode.insertBefore(sec,anchor.nextSibling);else anchor.parentNode.insertBefore(sec,anchor)}
      sec.querySelectorAll('.dw-card').forEach(attach)}
  }
  // saran langsung di kotak cari (dw_cari.php)
  var sIn=sb&&sb.querySelector('input[name=keywords]');
  if(sIn){
    var list=document.createElement('div');list.className='dw-suggest';list.id='dw-suggest';list.setAttribute('role','listbox');list.hidden=true;sb.appendChild(list);
    sIn.setAttribute('role','combobox');sIn.setAttribute('aria-autocomplete','list');sIn.setAttribute('aria-controls','dw-suggest');sIn.setAttribute('aria-expanded','false');sIn.setAttribute('autocomplete','off');
    var timer=null,seq=0,act=-1;
    var close=function(){list.hidden=true;act=-1;sIn.setAttribute('aria-expanded','false');sIn.removeAttribute('aria-activedescendant')};
    var mark=function(i){var opts=list.querySelectorAll('[role=option]');if(!opts.length)return;act=(i+opts.length)%opts.length;
      opts.forEach(function(o,k){o.classList.toggle('on',k===act);o.setAttribute('aria-selected',k===act?'true':'false')});sIn.setAttribute('aria-activedescendant',opts[act].id);opts[act].scrollIntoView({block:'nearest'})};
    var render=function(d){
      var all='advanced_search_result.php?keywords='+encodeURIComponent(d.q);
      list.innerHTML=d.items.length?d.items.map(function(x,i){return '<a role="option" id="dw-sg-'+i+'" aria-selected="false" class="dw-sg-item" href="'+esc(x.href)+'"><img src="'+esc(x.img)+'" alt=""><span class="dw-sg-name">'+esc(x.name)+'</span><span class="dw-sg-price">'+esc(x.price)+(x.old?' <s>'+esc(x.old)+'</s>':'')+'</span></a>'}).join('')
        +'<a class="dw-sg-all" href="'+all+'">Lihat semua hasil'+(d.total>d.items.length?' ('+d.total+')':'')+' <i class="fas fa-arrow-right"></i></a>'
        :'<p class="dw-sg-none">Tidak ada produk untuk “'+esc(d.q)+'”. <a href="semua_produk.php">Lihat semua produk</a></p>';
      list.hidden=false;act=-1;sIn.setAttribute('aria-expanded','true')};
    sIn.addEventListener('input',function(){
      clearTimeout(timer);var v=sIn.value.trim();if(v.length<2){close();return}
      timer=setTimeout(function(){var my=++seq;fetch('dw_cari.php?q='+encodeURIComponent(v),{credentials:'same-origin'}).then(function(r){return r.json()}).then(function(d){if(my===seq&&sIn.value.trim()===v)render(d)}).catch(close)},250)});
    sIn.addEventListener('keydown',function(e){
      if(list.hidden)return;
      if(e.key==='ArrowDown'){e.preventDefault();mark(act+1)}
      else if(e.key==='ArrowUp'){e.preventDefault();mark(act-1)}
      else if(e.key==='Enter'&&act>-1){e.preventDefault();location.href=list.querySelectorAll('[role=option]')[act].href}
      else if(e.key==='Escape'){close()}});
    document.addEventListener('click',function(e){if(!sb.contains(e.target))close()});
  }

  // HP: bar beli menempel di halaman produk, navigasi bawah di halaman lain
  var mobile=window.matchMedia('(max-width:768px)');
  if(piBuy){
    var stick=document.createElement('div');stick.className='dw-stickybuy';stick.setAttribute('aria-hidden','true');
    var ph=piHead.querySelector('h2');
    stick.innerHTML='<div class="dw-sb-price">'+(ph?ph.innerHTML:'')+'</div><button type="button" class="dw-btn" tabindex="-1">'+(piBuy.disabled?'Stok habis':'<i class="fas fa-shopping-bag"></i> Tambah')+'</button>';
    if(piBuy.disabled)stick.querySelector('button').disabled=true;
    stick.querySelector('button').onclick=function(){var sel=piBuy.form&&piBuy.form.querySelector('select:invalid,select[required]');
      if(sel&&!sel.value){piBuy.scrollIntoView({behavior:'smooth',block:'center'});sel.focus();return}piBuy.click()};
    document.body.appendChild(stick);document.body.classList.add('dw-has-sticky');
    if('IntersectionObserver' in window)new IntersectionObserver(function(en){stick.classList.toggle('show',!en[0].isIntersecting&&en[0].boundingClientRect.top<0)}).observe(piBuy);
  } else if(!cls.contains('dw-auth-page')&&!/checkout_/.test(location.pathname)){
    var cartA=document.querySelector('.dw-head-right a[href*="shopping_cart"]'),cartN=cartA&&cartA.querySelector('.dw-count'),here=location.pathname.split('/').pop()||'index.php';
    var nav=document.createElement('nav');nav.className='dw-bottomnav';nav.setAttribute('aria-label','Navigasi bawah');
    var item=function(href,icon,label,on,badge){return '<a href="'+href+'"'+(on?' class="on" aria-current="page"':'')+'><i class="'+icon+'"></i><span>'+label+'</span>'+(badge?'<b>'+badge+'</b>':'')+'</a>'};
    nav.innerHTML=item('index.php','fas fa-home','Beranda',cls.contains('dw-home'))
      +item('semua_produk.php','fas fa-th-large','Kategori',here==='semua_produk.php'||!!qs0.get('cPath'))
      +'<button type="button" class="dw-bn-search"><i class="fas fa-search"></i><span>Cari</span></button>'
      +item('wishlist.php','far fa-heart','Favorit',here==='wishlist.php','0')
      +item(cartA?cartA.getAttribute('href'):'shopping_cart.php','fas fa-shopping-bag','Keranjang',here==='shopping_cart.php',cartN&&cartN.textContent);
    nav.querySelector('.dw-bn-search').onclick=function(){if(sb){sb.classList.add('open');window.scrollTo({top:0,behavior:'smooth'});setTimeout(function(){sb.querySelector('input').focus()},250)}};
    document.body.appendChild(nav);document.body.classList.add('dw-has-bottomnav');
  }
  // pesan via WhatsApp: nama produk, pilihan yang dipilih, harga, dan tautan produk
  if(piBuy&&window.DW_WA){
    var waName=((piHead.querySelector('h1')||{}).textContent||'').trim(),waUrl=location.origin+location.pathname+'?products_id='+piBuy.dataset.productId;
    var waPrice=function(){var h=piHead.querySelector('h2');if(!h)return '';var sp=h.querySelector('.productSpecialPrice');return (sp||h).textContent.trim()};
    var waLink=function(text){return 'https://wa.me/'+window.DW_WA+'?text='+encodeURIComponent(text)};
    var waOrder=function(){var extra=0;var opts=[].map.call(piBuy.form?piBuy.form.querySelectorAll('select[name^="id["]'):[],function(sl){var o=sl.options[sl.selectedIndex],lb=sl.closest('.form-group')&&sl.closest('.form-group').querySelector('label');
        var adj=o&&sl.value&&o.text.match(/\(\s*([+-])\s*Rp\s*([\d.]+)\s*\)/);if(adj)extra+=(adj[1]==='-'?-1:1)*num(adj[2]);
        return o&&sl.value?(lb?lb.textContent.replace(/\*/g,'').trim()+': ':'')+o.text.replace(/\s*\(.*\)\s*$/,'').trim():''}).filter(Boolean);
      return 'Halo BilRay Atelier, saya mau pesan:\n'+'• '+waName+(opts.length?' ('+opts.join(', ')+')':'')+'\n• Harga: '+(extra?'Rp '+(num(waPrice())+extra).toLocaleString('id-ID'):waPrice())+'\n• Jumlah: 1\n\n'+waUrl};
    var wab=document.createElement('a');wab.className='btn btn-block btn-lg dw-wa-btn';wab.target='_blank';wab.rel='noopener';wab.href=waLink(waOrder());
    wab.innerHTML='<i class="fab fa-whatsapp"></i> Pesan via WhatsApp';
    wab.addEventListener('click',function(){wab.href=waLink(waOrder())});
    var favB=document.querySelector('.dw-fav-btn');(favB||piBuy).parentNode.insertBefore(wab,(favB||piBuy).nextSibling);
    var askLi=[].filter.call(document.querySelectorAll('.dw-pi-promise li'),function(li){return /WhatsApp/.test(li.textContent)})[0];
    if(askLi)askLi.innerHTML='<a href="'+waLink('Halo BilRay Atelier, saya mau tanya tentang '+waName+':\n'+waUrl)+'" target="_blank" rel="noopener"><i class="fab fa-whatsapp"></i> Tanya produk via WhatsApp</a>';
  }
  // keranjang: bar progres gratis ongkir
  var SHIP=window.DW_SHIP,scSub=document.querySelector('#bodyContent .cm-sc-order-subtotal');
  if(SHIP&&SHIP.over>0&&scSub&&SHIP.total>0){
    var need=SHIP.over-SHIP.total,pct=Math.min(100,Math.round(SHIP.total/SHIP.over*100)),rp=function(v){return 'Rp '+Math.ceil(v).toLocaleString('id-ID')};
    var fs=document.createElement('div');fs.className='dw-freeship'+(need<=0?' ok':'');
    fs.innerHTML='<p><i class="fas fa-truck"></i> '+(need<=0?'<b>Selamat, Anda dapat gratis ongkir!</b> Hemat '+rp(SHIP.fee)+' untuk pengiriman dalam Indonesia.':'Tambah <b>'+rp(need)+'</b> lagi untuk <b>gratis ongkir</b>.')+'</p>'
      +'<div class="dw-fs-bar" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="'+pct+'" aria-label="Kemajuan menuju gratis ongkir"><span style="width:'+pct+'%"></span></div>'
      +(need>0?'<a class="dw-link" href="semua_produk.php">Tambah produk <i class="fas fa-arrow-right"></i></a>':'');
    scSub.parentNode.insertBefore(fs,scSub);
  }
  // konfirmasi checkout: kotak kode kupon (formulir sendiri, karena halaman ini sudah berada di dalam formulir konfirmasi)
  var CP=window.DW_COUPON,coTable=document.querySelector('form[name=checkout_confirmation] .table');
  if(CP&&coTable){
    var cbox=document.createElement('div');cbox.className='dw-coupon';
    var cmsg=CP.msg?'<p class="dw-cp-msg '+(CP.msg.ok?'ok':'err')+'" role="status"><i class="fas fa-'+(CP.msg.ok?'check-circle':'exclamation-circle')+'"></i> '+esc(CP.msg.text)+'</p>':'';
    cbox.innerHTML=CP.code
      ?'<div class="dw-cp-on"><span><i class="fas fa-tag"></i> Kupon <b>'+esc(CP.code)+'</b> dipakai</span><button type="button" class="dw-cp-del">Lepas</button></div>'+cmsg
      :'<label for="dw-cp-code">Punya kode kupon?</label><div class="dw-cp-row"><input id="dw-cp-code" type="text" autocomplete="off" autocapitalize="characters" spellcheck="false" maxlength="32" placeholder="Contoh: SELAMATDATANG10"><button type="button" class="dw-cp-apply">Pakai</button></div>'+cmsg;
    var post=function(fields){var f=document.createElement('form');f.method='post';f.action=CP.action;fields.formid=CP.token;
      Object.keys(fields).forEach(function(k){var i=document.createElement('input');i.type='hidden';i.name=k;i.value=fields[k];f.appendChild(i)});document.body.appendChild(f);f.submit()};
    var ap=cbox.querySelector('.dw-cp-apply'),inp=cbox.querySelector('#dw-cp-code'),dl=cbox.querySelector('.dw-cp-del');
    if(ap){ap.onclick=function(){ap.disabled=true;ap.textContent='…';post({aksi:'pakai',kode:inp.value})};
      inp.addEventListener('keydown',function(e){if(e.key==='Enter'){e.preventDefault();ap.click()}})}
    if(dl)dl.onclick=function(){post({aksi:'hapus'})};
    var tcard=coTable.closest('.border,.card')||coTable;tcard.parentNode.insertBefore(cbox,tcard.nextSibling);
  }
  // hitung mundur promo (jam server sebagai acuan agar jam perangkat yang meleset tidak berpengaruh)
  var PROMO=window.DW_PROMO||{},skew=(window.DW_NOW||Date.now())-Date.now();
  function left(t){return t-(Date.now()+skew)}
  function fmtLeft(ms){var s=Math.max(0,Math.floor(ms/1000)),d=Math.floor(s/86400),h=Math.floor(s%86400/3600),m=Math.floor(s%3600/60),x=s%60,p=function(n){return(n<10?'0':'')+n};
    return d>0?d+' hari '+h+' jam':p(h)+':'+p(m)+':'+p(x)}
  function countdown(el,t){var tick=function(){var ms=left(t);if(ms<=0){location.reload();return}el.textContent=fmtLeft(ms);setTimeout(tick,ms<86400000?1000:60000)};tick()}
  if(piBuy&&PROMO[piBuy.dataset.productId]){
    var cd=document.createElement('p');cd.className='dw-countdown';cd.innerHTML='<i class="far fa-clock"></i> Promo berakhir dalam <b></b>';
    var ph2=piHead.querySelector('h2');if(ph2)ph2.parentNode.insertBefore(cd,ph2.nextSibling);countdown(cd.querySelector('b'),PROMO[piBuy.dataset.productId]);
  }
  if(cls.contains('dw-p-specials')){var ends=Object.keys(PROMO).map(function(k){return PROMO[k]}).filter(function(t){return left(t)>0});
    var hro=document.querySelector('#bodyContent .dw-cat-hero');
    if(ends.length&&hro){var cd2=document.createElement('p');cd2.className='dw-countdown dw-countdown-hero';cd2.innerHTML='<i class="far fa-clock"></i> Promo terdekat berakhir dalam <b></b>';hro.appendChild(cd2);countdown(cd2.querySelector('b'),Math.min.apply(null,ends))}}

  // checkout: penanda langkah di atas halaman
  var prog=document.querySelector('#bodyContent .progress-hooks');
  if(prog){
    var labels=[].map.call(prog.querySelectorAll('.row .col'),function(c){return c.textContent.trim()}),bar=prog.querySelector('.progress-bar'),w=bar?parseFloat(bar.style.width)||0:0;
    var curStep=Math.max(1,Math.min(labels.length,Math.round(w/(100/labels.length))));
    var names=['Pengiriman','Pembayaran','Konfirmasi'];
    var ol=document.createElement('ol');ol.className='dw-co-steps';ol.setAttribute('aria-label','Langkah checkout');
    ol.innerHTML=labels.map(function(l,i){var st=i+1<curStep?'done':(i+1===curStep?'on':'');return '<li class="'+st+'"'+(st==='on'?' aria-current="step"':'')+'><span>'+(st==='done'?'<i class="fas fa-check"></i>':i+1)+'</span><b>'+esc(names[i]||l)+'</b></li>'}).join('');
    var t1=document.querySelector('#bodyContent h1');var host=t1?(t1.closest('[class*="col-"]')||t1):null;
    if(host)host.parentNode.insertBefore(ol,host);else document.getElementById('bodyContent').insertBefore(ol,document.getElementById('bodyContent').firstChild);
    prog.classList.add('dw-hide');
  }
  // sukses checkout: tautan langsung ke status pesanan
  var U=window.DW_USER;
  if(cls.contains('dw-p-checkout_success')&&U&&U.last_order){var lg=document.querySelector('.cm-cs-thank-you .list-group');
    if(lg){var a0=document.createElement('a');a0.className='list-group-item list-group-item-action dw-cs-track';a0.href='cek_pesanan.php?no='+U.last_order;
      a0.innerHTML='<span class="text-primary">Cek status pesanan #'+U.last_order+'</span>, kapan saja tanpa perlu masuk.';lg.insertBefore(a0,lg.firstChild)}}

  // halaman akun: menu samping (desktop) / tab (HP)
  var acctMap={account:'home',account_edit:'edit',address_book:'alamat',address_book_process:'alamat',account_password:'sandi',account_history:'pesanan',account_history_info:'pesanan',account_newsletters:'notif',account_notifications:'notif',gdpr:'gdpr'};
  var pg=(document.body.className.match(/dw-p-([a-z_]+)/)||[])[1],bc=document.getElementById('bodyContent');
  if(U&&pg&&acctMap[pg]&&bc&&!document.querySelector('.dw-acct')){
    var acctNav=[['home','account.php','fas fa-th-large','Ringkasan'],['pesanan','account_history.php','fas fa-receipt','Pesanan saya'],['cek','cek_pesanan.php','fas fa-truck','Cek status pesanan'],['edit','account_edit.php','far fa-user','Informasi akun'],['alamat','address_book.php','fas fa-map-marker-alt','Buku alamat'],['sandi','account_password.php','fas fa-lock','Kata sandi'],['notif','account_notifications.php','far fa-bell','Notifikasi'],['gdpr','gdpr.php','fas fa-user-shield','Data pribadi'],['out','logoff.php','fas fa-sign-out-alt','Keluar']];
    var lay=document.createElement('div');lay.className='dw-acct';
    lay.innerHTML='<aside class="dw-acct-nav"><div class="dw-acct-hi"><span class="dw-eyebrow">Akun saya</span><b>Halo, '+esc(U.name||'')+'</b></div><nav>'+acctNav.map(function(n){return '<a href="'+n[1]+'"'+(n[0]===acctMap[pg]?' class="on" aria-current="page"':'')+'><i class="'+n[2]+'"></i>'+n[3]+'</a>'}).join('')+'</nav></aside><div class="dw-acct-main"></div>';
    var mainA=lay.querySelector('.dw-acct-main');while(bc.firstChild)mainA.appendChild(bc.firstChild);bc.appendChild(lay);
    mainA.querySelectorAll('table').forEach(function(t){if(!t.closest('.table-responsive')){var wr=document.createElement('div');wr.className='table-responsive';t.parentNode.insertBefore(wr,t);wr.appendChild(t)}});
    if(pg==='account'){
      var oldT=mainA.querySelector('.cm-account-title h1');if(oldT)oldT.textContent='Ringkasan akun';
      var tiles=[].filter.call(mainA.querySelectorAll('.list-group'),function(){return true}),tileWrap=tiles.length?tiles[0].parentNode:null;
      var cards=[['account_history.php','fas fa-receipt','Pesanan saya','Riwayat dan rincian semua pesanan Anda.'],['account_edit.php','far fa-user','Informasi akun','Nama, email, dan nomor telepon.'],['address_book.php','fas fa-map-marker-alt','Buku alamat','Alamat pengiriman Anda.'],['account_password.php','fas fa-lock','Kata sandi','Ganti kata sandi akun.'],['wishlist.php','far fa-heart','Favorit','Produk yang Anda simpan.'],['account_notifications.php','far fa-bell','Notifikasi','Kabar produk dan buletin.']];
      var grid=document.createElement('div');grid.className='dw-acct-cards';
      grid.innerHTML=(U.last_order?'<a class="dw-acct-card dw-acct-last" href="cek_pesanan.php?no='+U.last_order+'"><i class="fas fa-truck"></i><b>Pesanan terakhir #'+U.last_order+'</b><span>Lihat status dan rinciannya.</span></a>':'')
        +cards.map(function(c){return '<a class="dw-acct-card" href="'+c[0]+'"><i class="'+c[1]+'"></i><b>'+c[2]+'</b><span>'+c[3]+'</span></a>'}).join('');
      if(tileWrap){tileWrap.classList.add('dw-hide');tileWrap.parentNode.insertBefore(grid,tileWrap)}
    }
  }

  // halaman info: tombol "Lanjutkan" ke beranda tidak perlu; formulir kontak: label tombol yang jelas
  if(/dw-p-(privacy|shipping|conditions)\b/.test(document.body.className))document.querySelectorAll('#bodyContent a.btn-light[href*="index.php"]').forEach(function(a){(a.closest('.text-right,.buttonSet')||a).classList.add('dw-hide')});
  var cuBtn=document.querySelector('form[name=contact_us] button[type=submit]');if(cuBtn)cuBtn.innerHTML='<i class="fas fa-paper-plane"></i> Kirim pesan';
  // pencarian lanjutan: sederhanakan supaya pembeli tidak bingung
  if(document.body.classList.contains('dw-p-advanced_search')){
    var h1=document.querySelector('#bodyContent h1');
    if(h1){h1.textContent='Cari produk';var ip=document.createElement('p');ip.className='dw-intro';ip.innerHTML='Ketik nama produk, lalu persempit dengan kategori atau kisaran harga. Ingin melihat semuanya? <a href="semua_produk.php">Buka katalog lengkap</a>.';h1.parentNode.insertBefore(ip,h1.nextSibling)}
    ['#entryManufacturers','#entryIncludeSubs'].forEach(function(q){var e=document.querySelector(q);if(e){var g=e.closest('.form-group');if(g)g.classList.add('dw-hide')}});
    document.querySelectorAll('#bodyContent [data-toggle="modal"],#bodyContent a[href="#helpSearch"],#bodyContent .buttonSet .btn-light').forEach(function(b){b.classList.add('dw-hide')});
    var kw=document.getElementById('inputKeywords');if(kw){if(kw.value==='%')kw.value='';kw.placeholder='Contoh: tote, sling, ransel';}
    var pf=document.getElementById('PriceFrom'),pt=document.getElementById('PriceTo');if(pf)pf.placeholder='Min. (Rp)';if(pt)pt.placeholder='Maks. (Rp)';
  }
  // tab kategori beranda
  var tabs=document.querySelectorAll('.dw-tabs button');
  tabs.forEach(function(t){t.onclick=function(){
    tabs.forEach(function(x){x.classList.toggle('on',x===t)});
    document.querySelectorAll('#dw-all .dw-card').forEach(function(c){c.style.display=(t.dataset.cat==='0'||c.dataset.cat===t.dataset.cat)?'':'none'});
  }});
  count();

  // Halaman favorit
  var w=document.getElementById('dw-wishlist');
  if(w){
    (function render(){
      var a=get();
      if(!a.length){w.innerHTML='<div class="dw-empty-state"><i class="far fa-heart"></i><h2>Belum ada favorit</h2><p>Tekan ikon hati pada produk untuk menyimpannya di sini.</p><a class="dw-btn" href="index.php">Mulai belanja</a></div>';return}
      w.innerHTML='<div class="dw-grid">'+a.map(function(x){
        var e=function(s){var d=document.createElement('div');d.textContent=s;return d.innerHTML};
        return '<div class="dw-card-wrap"><a class="dw-card" href="'+e(x.href)+'"><div class="dw-card-img"><img src="'+e(x.img)+'" alt=""></div><div class="dw-card-body"><p class="dw-card-title">'+e(x.title)+'</p><p class="dw-card-price"><span class="dw-price">'+e(x.price)+'</span></p></div></a><button class="dw-link dw-del" data-id="'+e(x.id)+'" type="button">Hapus dari favorit</button></div>'}).join('')+'</div>';
      w.querySelectorAll('.dw-del').forEach(function(bt){bt.onclick=function(){set(get().filter(function(x){return x.id!=bt.dataset.id}));render()}});
    })();
  }
})();

// banner geser beranda (panah)
(function(){
  var tr=document.querySelector('.dw-ban-track');if(!tr)return;
  function step(d){var w=(tr.querySelector('.dw-ban')||{}).offsetWidth||tr.clientWidth/2;tr.scrollBy({left:d*(w+14),behavior:'smooth'})}
  var pv=document.querySelector('.dw-ban-nav.prev'),nx=document.querySelector('.dw-ban-nav.next');
  if(pv)pv.onclick=function(){step(-1)};if(nx)nx.onclick=function(){step(1)};
})();

// halaman produk (varian, jumlah, kotak beli, favorit, tab)
(function(){
  var root=document.getElementById('dw-pdp');if(!root)return;
  var cfg;try{cfg=JSON.parse(root.getAttribute('data-cfg'))}catch(e){return}
  var $=function(id){return document.getElementById(id)},form=$('dw-pdp-form'),qtyIn=$('dw-qty'),sel={},qty=1;
  function fmt(n){return 'Rp '+Math.round(n).toLocaleString('id-ID')}
  function extra(){var a=0;for(var o in sel){var v=cfg.opts[o]&&cfg.opts[o].vals[sel[o]];if(v)a+=v.add||0}return a}
  function names(){var n=[];for(var o in sel){var v=cfg.opts[o]&&cfg.opts[o].vals[sel[o]];if(v)n.push(v.n)}return n}
  function maxQty(){return cfg.allow?99:Math.max(1,cfg.stock)}
  function render(){
    var add=extra(),now=cfg.base+add,old=cfg.old?cfg.old+add:0,nm=names();
    $('dw-pdp-now').textContent=fmt(now);var o=$('dw-pdp-old');o.textContent=old?fmt(old):'';o.hidden=!old;
    $('dw-sub').textContent=fmt(now*qty);
    $('dw-buy-var').textContent=nm.length?nm.join(' · '):cfg.name;
    $('dw-buy-stock').textContent=cfg.stock>0?(cfg.stock<=5?'Sisa '+cfg.stock:'Stok tersedia: '+cfg.stock):'Stok habis';
    root.querySelectorAll('.dw-opt').forEach(function(w){var oid=w.getAttribute('data-o'),v=cfg.opts[oid]&&cfg.opts[oid].vals[sel[oid]];w.querySelector('.dw-opt-sel').textContent=v?v.n:'pilih'});
    root.querySelectorAll('.dw-vchip').forEach(function(c){var on=sel[c.getAttribute('data-o')]==c.getAttribute('data-v');c.classList.toggle('on',on);c.setAttribute('aria-checked',on?'true':'false')});
    [].slice.call(form.querySelectorAll('input[data-opt]')).forEach(function(i){i.remove()});
    for(var k in sel){var i=document.createElement('input');i.type='hidden';i.name='id['+k+']';i.value=sel[k];i.setAttribute('data-opt','1');form.appendChild(i)}
    $('dw-f-qty').value=qty;qtyIn.value=qty;
    var txt='Halo '+cfg.shop+', saya mau pesan:\n• '+cfg.name+(nm.length?' ('+nm.join(', ')+')':'')+'\n• Jumlah: '+qty+'\n• Harga: '+fmt(now)+'\n'+cfg.url;
    var wa='https://wa.me/'+cfg.wa+'?text='+encodeURIComponent(txt);['dw-chat','dw-chat2'].forEach(function(id){var a=$(id);if(a)a.href=wa});
    var out=cfg.stock<=0&&!cfg.allow;['dw-add','dw-now','dw-add2','dw-now2'].forEach(function(id){var b=$(id);if(b)b.disabled=out});
    if(out){$('dw-now').textContent='Stok habis'}
  }
  function chooseImg(src){if(!src)return;$('dw-pdp-img').src=src;$('dw-buy-img').src=src;[].forEach.call(root.querySelectorAll('.dw-thumb'),function(t){t.classList.toggle('on',t.getAttribute('data-src')===src)})}
  root.addEventListener('click',function(e){
    var c=e.target.closest('.dw-vchip');
    if(c){var o=c.getAttribute('data-o'),v=c.getAttribute('data-v');sel[o]=v;var val=cfg.opts[o].vals[v];if(val&&val.img)chooseImg(val.img);render();return}
    var t=e.target.closest('.dw-thumb');if(t)chooseImg(t.getAttribute('data-src'));
  });
  var first=Object.keys(cfg.opts);
  first.forEach(function(o,i){var ks=(cfg.opts[o].order||Object.keys(cfg.opts[o].vals)).map(String);if(ks.length){sel[o]=ks[0];var v=cfg.opts[o].vals[ks[0]];if(v&&v.img&&i===0)chooseImg(v.img)}});
  // jumlah
  function setQty(n){n=parseInt(n,10)||1;qty=Math.min(maxQty(),Math.max(1,n));render()}
  $('dw-qty-minus').onclick=function(){setQty(qty-1)};$('dw-qty-plus').onclick=function(){setQty(qty+1)};
  qtyIn.onchange=function(){setQty(qtyIn.value)};
  // beli
  function add(){form.submit()}
  function buy(){var fd=new FormData(form);fetch(form.action,{method:'POST',body:fd,credentials:'same-origin',redirect:'follow'}).then(function(){location.href=cfg.cart}).catch(function(){form.submit()})}
  $('dw-add').onclick=add;$('dw-add2').onclick=add;$('dw-now').onclick=buy;$('dw-now2').onclick=buy;
  // favorit & bagikan
  function favs(){try{return JSON.parse(localStorage.getItem('dw-fav')||'[]')}catch(e){return[]}}
  function isFav(){return favs().some(function(x){return x.id==cfg.pid})}
  function paintFav(){var b=$('dw-fav'),on=isFav();b.classList.toggle('on',on);b.querySelector('i').className=(on?'fas':'far')+' fa-heart';b.querySelector('span').textContent=on?'Tersimpan di favorit':'Simpan ke favorit'}
  $('dw-fav').onclick=function(){var a=favs(),i=a.findIndex(function(x){return x.id==cfg.pid});if(i>-1)a.splice(i,1);else a.push({id:String(cfg.pid),title:cfg.name,img:cfg.main,price:fmt(cfg.base),href:cfg.href});
    try{localStorage.setItem('dw-fav',JSON.stringify(a))}catch(e){}paintFav();var c=$('dw-fav-count');if(c){c.textContent=a.length||'';c.style.display=a.length?'':'none'}};
  paintFav();
  $('dw-share').onclick=function(){var b=this;if(navigator.share){navigator.share({title:cfg.name,url:cfg.url}).catch(function(){})}else if(navigator.clipboard){navigator.clipboard.writeText(cfg.url).then(function(){b.innerHTML='<i class="fas fa-check"></i> Tautan disalin';setTimeout(function(){b.innerHTML='<i class="fas fa-share-alt"></i> Bagikan'},1800)})}};
  // deskripsi
  var d=$('dw-desc'),m=$('dw-desc-more');
  if(d&&m&&d.scrollHeight>560){d.classList.add('clamp');m.hidden=false;m.onclick=function(){var o=d.classList.toggle('clamp');m.textContent=o?'Lihat selengkapnya':'Sembunyikan'}}
  // tab bagian
  var tabs=[].slice.call(root.querySelectorAll('.dw-pdp-tabs a'));
  if('IntersectionObserver' in window){
    var io=new IntersectionObserver(function(en){en.forEach(function(x){if(x.isIntersecting){tabs.forEach(function(t){t.classList.toggle('on',t.getAttribute('href')==='#'+x.target.id)})}})},{rootMargin:'-30% 0px -60% 0px'});
    tabs.forEach(function(t){var s=document.querySelector(t.getAttribute('href'));if(s)io.observe(s)});
  }
  render();
})();
