<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// ── Raiz: redireciona para dashboard ──────────────────────
$routes->get('/', function () {
    return redirect()->to(base_url('dashboard'));
});

// ── Autenticação (sem filtro) ──────────────────────────────
$routes->group('auth', function ($routes) {
    $routes->get('login',  'Auth::login');
    $routes->post('login', 'Auth::doLogin');
    $routes->get('logout', 'Auth::logout');
});

// ── Rotas protegidas (requerem login) ──────────────────────
$routes->group('', ['filter' => 'auth'], function ($routes) {

    // Dashboard (roteia por perfil no controller)
    $routes->get('dashboard', 'Dashboard::index');

    // Processos
    $routes->get('processos',           'Processos::index');
    $routes->get('processos/meus',      'Processos::meus');
    $routes->get('processos/pendentes', 'Processos::pendentes');
    $routes->get('processos/(:num)',    'Processos::show/$1');
    $routes->get('processos/busca',     'Processos::busca');

    // Distribuição (gestor/admin)
    $routes->get( 'distribuicao',                 'Distribuicao::index');
    $routes->get( 'distribuicao/regras',          'Distribuicao::regras');
    $routes->get( 'distribuicao/automatico',      'Distribuicao::automatico');
    $routes->get( 'distribuicao/atribuir/(:num)', 'Distribuicao::atribuir/$1');
    $routes->post('distribuicao/atribuir/(:num)', 'Distribuicao::doAtribuir/$1');

    // Prazos
    $routes->get( 'prazos',        'Prazos::index');
    $routes->get( 'prazos/meus',   'Prazos::meus');
    $routes->get( 'prazos/novo',   'Prazos::novo');
    $routes->post('prazos/novo',   'Prazos::criar');
    $routes->get( 'prazos/(:num)', 'Prazos::show/$1');

    // Movimentações
    $routes->get('movimentacoes',        'Movimentacoes::index');
    $routes->get('movimentacoes/minhas', 'Movimentacoes::minhas');

    // Partes / Clientes
    $routes->get('partes',        'Partes::index');
    $routes->get('partes/(:num)', 'Partes::show/$1');

    // Advogados
    $routes->get('advogados',        'Advogados::index');
    $routes->get('advogados/(:num)', 'Advogados::show/$1');

    // Relatórios
    $routes->get('relatorios',            'Relatorios::index');
    $routes->get('relatorios/(:segment)', 'Relatorios::show/$1');

    // Perfil do usuário
    $routes->get('perfil', 'Perfil::index');

    // ── Apenas admin/gestor ─────────────────────────────────
    $routes->group('', ['filter' => 'auth:admin,gestor'], function ($routes) {

        // Importações CNJ
        $routes->get( 'importacoes',                  'Importacoes::index');
        $routes->get( 'importacoes/sync',             'Importacoes::sync');
        $routes->post('importacoes/busca',            'Importacoes::doBusca');
        $routes->get( 'importacoes/resultado',        'Importacoes::resultado');
        $routes->post('importacoes/importar',         'Importacoes::importar');
        $routes->get( 'importacoes/testar/(:segment)','Importacoes::testar/$1');
        $routes->get( 'importacoes/tribunais',        'Importacoes::tribunais');
        $routes->post('importacoes/tribunais/salvar', 'Importacoes::salvarTribunal');
        $routes->get(  'importacoes/planilha',                'Importacoes::planilha');
        $routes->post( 'importacoes/planilha/processar',     'Importacoes::processarPlanilha');
        $routes->post( 'importacoes/planilha/importar-item', 'Importacoes::importarItem');
        $routes->post( 'importacoes/planilha/importar-lote', 'Importacoes::importarLote');
    });

    // ── Apenas admin ────────────────────────────────────────
    $routes->group('', ['filter' => 'auth:admin'], function ($routes) {
        $routes->get( 'usuarios',               'Usuarios::index');
        $routes->get( 'usuarios/criar',         'Usuarios::novo');
        $routes->post('usuarios/criar',         'Usuarios::criar');
        $routes->get( 'usuarios/(:num)',        'Usuarios::show/$1');
        $routes->get( 'usuarios/(:num)/editar', 'Usuarios::editar/$1');
        $routes->post('usuarios/(:num)/editar', 'Usuarios::atualizar/$1');
        $routes->post('usuarios/(:num)/toggle', 'Usuarios::ativarDesativar/$1');

        $routes->get('configuracoes',           'Configuracoes::index');
        $routes->get('configuracoes/(:segment)','Configuracoes::show/$1');

        $routes->get('audit-log', 'AuditLog::index');
    });
});
