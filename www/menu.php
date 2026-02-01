<?php
$uri_path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri_segments = explode('/', $uri_path);
$url = $uri_segments[1];
?>          
          <ul id="sidebarnav">
            <li class="nav-small-cap">
              <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
              <span class="hide-menu">Home</span>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link <?php if($url=='home.php' or $url=='homehistory.php'){ echo"active"; } ?>" href="home.php" aria-expanded="false">
                <span>
                  <i class="ti ti-layout-dashboard"></i>
                </span>
                <span class="hide-menu">Buku Kas</span>
              </a>
            </li>
            <li class="nav-small-cap">
              <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
              <span class="hide-menu">Expedisi</span>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link <?php if($url=='suratjalan.php'){ echo"active"; } ?>" href="suratjalan.php" aria-expanded="false">
                <span>
                  <i class="ti ti-article"></i>
                </span>
                <span class="hide-menu">Surat Jalan</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link <?php if($url=='armadakembali.php'){ echo"active"; } ?>" href="armadakembali.php" aria-expanded="false">
                <span>
                  <i class="ti ti-alarm"></i>
                </span>
                <span class="hide-menu">Armada Kembali</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link <?php if($url=='pemasukan.php' or $url=='pemasukanhistory.php'){ echo"active"; } ?>" href="pemasukan.php" aria-expanded="false">
                <span>
                  <i class="ti ti-currency-bitcoin"></i>
                </span>
                <span class="hide-menu">pemasukan</span>
              </a>
            </li>            
            <li class="sidebar-item">
              <a class="sidebar-link <?php if($url=='perbaikan.php' or $url=='perbaikanhistory.php'){ echo"active"; } ?>" href="perbaikan.php" aria-expanded="false">
                <span>
                  <i class="ti ti-navigation-off"></i>
                </span>
                <span class="hide-menu">Perbaikan Armada</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link <?php if($url=='pengganti.php' or $url=='penggantihistory.php'){ echo"active"; } ?>" href="pengganti.php" aria-expanded="false">
                <span>
                  <i class="ti ti-rss"></i>
                </span>
                <span class="hide-menu">Pengganti</span>
              </a>
            </li> 	            		
            <li class="sidebar-item">
              <a class="sidebar-link <?php if($url=='laporanumum.php' or $url=='laporanarmada.php' or $url=='laporantagihan.php' or $url=='tagihan.php' or $url=='tagihanlihat.php' or $url=='laporanindukcontrol.php'){ echo"active"; } ?>" href="#" data-target="#drop11" data-toggle="collapse"
              aria-expanded="false">
                <span>
                  <i class="ti ti-printer"></i>
                </span>
                <span class="hide-menu">Laporan</span>
              </a>
                <div class="dropdown-menu" id="drop11" style="right : 1px;">
                  <div class="message-body">
                    <a href="laporanumum.php" class="d-flex align-items-center gap-2 dropdown-item">
                      <i class="ti ti-files fs-6"></i>
                      <p class="mb-0 fs-3">Umum</p>
                    </a>
                    <a href="laporanarmada.php" class="d-flex align-items-center gap-2 dropdown-item">
                      <i class="ti ti-truck fs-6"></i>
                      <p class="mb-0 fs-3">Armada</p>
                    </a>
                    <a href="laporantagihan.php" class="d-flex align-items-center gap-2 dropdown-item">
                      <i class="ti ti-check fs-6"></i>
                      <p class="mb-0 fs-3">Tagihan</p>
                    </a>
                    <a href="laporanindukcontrol.php" class="d-flex align-items-center gap-2 dropdown-item">
                      <i class="ti ti-confucius fs-6"></i>
                      <p class="mb-0 fs-3">Induk Kontrol</p>
                    </a>
                    <!--<a href="laporanexpedisi.php" class="d-flex align-items-center gap-2 dropdown-item">
                      <i class="ti ti-share fs-6"></i>
                      <p class="mb-0 fs-3">Expedisi</p>
                    </a>-->
                  </div>
                </div>
            </li>           
            <li class="nav-small-cap">
              <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
              <span class="hide-menu">Master</span>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link <?php if($url=='nopol.php'){ echo"active"; } ?>" href="nopol.php" aria-expanded="false">
                <span>
                  <i class="ti ti-truck"></i>
                </span>
                <span class="hide-menu">Nopol</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link <?php if($url=='kota.php'){ echo"active"; } ?>" href="kota.php" aria-expanded="false">
                <span>
                  <i class="ti ti-home"></i>
                </span>
                <span class="hide-menu">Kota</span>
              </a>
            </li> 
            <li class="sidebar-item">
              <a class="sidebar-link <?php if($url=='mitra.php'){ echo"active"; } ?>" href="mitra.php" aria-expanded="false">
                <span>
                  <i class="ti ti-world"></i>
                </span>
                <span class="hide-menu">Mitra</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link <?php if($url=='rute.php'){ echo"active"; } ?>" href="rute.php" aria-expanded="false">
                <span>
                  <i class="ti ti-reload"></i>
                </span>
                <span class="hide-menu">Rute</span>
              </a>
            </li> 
            <li class="sidebar-item">
              <a class="sidebar-link <?php if($url=='rumusongkos.php'){ echo"active"; } ?>" href="rumusongkos.php" aria-expanded="false">
                <span>
                  <i class="ti ti-brand-flickr"></i>
                </span>
                <span class="hide-menu">Rumus Ongkos</span>
              </a>
            </li>                                                           
          </ul>