<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Auth routes
$routes->get('/', 'Auth::index');
$routes->get('/login', 'Auth::index');
$routes->post('/auth/login', 'Auth::login');
$routes->get('/auth/logout', 'Auth::logout');
$routes->post('/kontrak-setujui/(:num)', 'Dashboard::setujuiKontrak/$1');

//Calon Karyawan Auth
$routes->get('/login/user', 'Auth::user');
$routes->post('/auth/login/user', 'Auth::login_user');
$routes->get('/auth/logout/user', 'Auth::logout_user');
$routes->get('/dashboard-user', 'Dashboard::user_dashboard');

// Dashboard route
$routes->get('/dashboard', 'Dashboard::index');

// KontrakBaru routes
$routes->resource('KontrakBaru');
$routes->get('/dashboard-puslit', 'KontrakBaru::dashboard_puslit');
$routes->get('/kontrak-baru', 'KontrakBaru::index');
$routes->get('/kontrak-baru/tambah', 'KontrakBaru::tambah');
$routes->post('/tambah-kontrak/store', 'KontrakBaru::store');
$routes->get('/kontrak-baru/update', 'KontrakBaru::updated');
$routes->get('/kontrak-view/(:num)', 'KontrakBaru::view/$1');
$routes->get('/kontrak-baru/edit/(:num)', 'KontrakBaru::edit/$1');
$routes->get('/kontrak/details/(:num)', 'KontrakBaru::getKontrakDetails/$1');
$routes->get('/kontrak-baru/dakung', 'KontrakBaru::dakung');
$routes->get('/kontrak-baru/tambahdakung', 'KontrakBaru::tambahdakung');
$routes->post('/tambah-kontrak/storedakung', 'KontrakBaru::storedakung');
$routes->get('/kontrak-baru/dakungg', 'KontrakBaru::showForm');


// KontrakPerpanjangan routes
$routes->get('/kontrak-perpanjangan', 'KontrakPerpanjangan::perpanjangan');
$routes->get('/kontrak-perpanjangan/cari_kontrak', 'KontrakPerpanjangan::cari_kontrak');
$routes->get('/kontrak-perpanjangan/tambah_perpanjangan', 'KontrakPerpanjangan::tambah_perpanjangan');
$routes->post('/tambah-kontrak/simpan_perpanjangan','KontrakPerpanjangan::simpan_perpanjangan');
$routes->get('/kontrak-baru/edit-perpanjangan/(:num)', 'KontrakPerpanjangan::edit_perpanjangan/$1');
$routes->post('kontrak/search', 'KontrakPerpanjangan::search');
$routes->get('/kontrak-perpanjangan/edit-perpanjangan-by-no/(:num)', 'KontrakPerpanjangan::edit_perpanjangan_by_no/$1');
$routes->get('/kontrak-perpanjangan-view/(:num)', 'KontrakPerpanjangan::view_perpanjangan/$1');
$routes->post('/perpanjangan/perpanjangan_by_no/(:num)', 'KontrakPerpanjangan::perpanjangan_by_no/$1');


// PuslitController routes
$routes->post('/kontrak-baru/kirim', 'PuslitController::kirim');
$routes->post('/puslit/update/(:num)', 'PuslitController::updatepuslit/$1');

// SuperAdmin routes
$routes->get('/datamaster-admin', 'SuperAdmin::add_admin');
$routes->get('/datamaster-tampilan', 'SuperAdmin::tampilan');
$routes->post('/superadmin/save_admin', 'SuperAdmin::save_admin');
$routes->get('/datamaster-puslit', 'SuperAdmin::add_puslit');
$routes->post('/superadmin/save_puslit', 'SuperAdmin::save_puslit');
$routes->get('/superadmin/edit_puslit/(:num)', 'SuperAdmin::edit_puslit/$1');
$routes->post('/superadmin/update_puslit', 'SuperAdmin::update_puslit');
$routes->post('/superadmin/delete_puslit', 'SuperAdmin::delete_puslit');
$routes->get('/datamaster-lokasi', 'SuperAdmin::add_lokasi');
$routes->post('/superadmin/save_lokasi', 'SuperAdmin::save_lokasi');

// SDMController routes
$routes->get('/list-rdl', 'SDMController::rdl');
$routes->get('/list-kontrak', 'KontrakBaru::kontrak');
$routes->post('/kontrak-baru/setujui', 'SDMController::kadivsdm');
$routes->post('/list-disetujui/kirim', 'SDMController::kirimkadiv');
$routes->get('/list-disetujui', 'SDMController::disetujui');
$routes->get('/list-dari-puslit', 'SDMController::list_dari_puslit');
$routes->get('/list-dari-rdl', 'SDMController::list_dari_rdl');
$routes->post('/kontrak/list-sdm', 'SDMController::kirimSDM');
$routes->post('/setujui-kontrak', 'SDMController::SDM');
$routes->get('/sdm/edit/(:num)', 'SDMController::editsdm/$1');
$routes->post('/sdm/update/(:num)', 'SDMController::updatesdm/$1');
$routes->get('/list-ditolak-dari-sevpbs', 'SDMController::sevpbsmenolak');
$routes->get('/list-ditolak-dari-kadiv', 'SDMController::kadivmenolak');


// KADIVController routes
$routes->get('/list-kontrak-kadiv', 'KADIVController::listKadiv');
$routes->post('/kontrak-baru/setujuikadiv', 'KADIVController::kadiv');
$routes->get('/list-disetujui-kadiv', 'KADIVController::disetujuikadiv');
$routes->post('/reviewkadiv', 'KADIVController::reviewkadiv');
$routes->get('/list-ditolak-kadiv', 'KADIVController::ditolakkadiv');
$routes->post('/kirimsevp', 'KADIVController::kirimSEVP');

// SEVPBSController routes
$routes->get('/list-sevp', 'SEVPBSController::listSEVP');
$routes->post('/kontrak/list-sevp', 'SEVPBSController::SEVP');
$routes->get('/list-tanda-tangan', 'SEVPBSController::listTTD');
$routes->post('/reviewsevp', 'SEVPBSController::reviewsevp');
$routes->get('/list-ditolak-sevp', 'SEVPBSController::ditolaksevp');
$routes->get('/sevpbs/edit/(:num)', 'SEVPBSController::editsevpbs/$1');
$routes->post('/sevpbs/update/(:num)', 'SEVPBSController::updatesevpbs/$1');
$routes->post('/kirim-ke-ck', 'SEVPBSController::kirimCKdanSDM');


// KaryawanBaruController routes
$routes->get('/kontrak-calon-karyawan', 'KaryawanBaruController::kontrakCK');
$routes->post('/user/setujuick', 'KaryawanBaruController::disetujuick');



$routes->get('export/excel', 'ExportController::exportExcel');
$routes->get('export/pdf', 'ExportController::exportPDF');
$routes->get('export/word', 'ExportController::exportWord');

