<?php
declare(strict_types=1);

/**
 * Route definitions: [METHOD, PATTERN, CONTROLLER, ACTION, [MIDDLEWARES]]
 */
return [
    // Web Pages
    ['GET',  '/',                  'HomeController',       'index'],
    ['GET',  '/about',             'AboutController',      'index'],
    ['GET',  '/careers',           'CareerController',     'index'],
    ['GET',  '/careers/{slug}',    'CareerController',     'show'],
    ['GET',  '/services',          'ServiceController',    'index'],
    ['GET',  '/products',          'ProductController',    'index'],
    ['GET',  '/products/{slug}',   'ProductController',    'show'],
    ['GET',  '/contact',           'ContactController',    'index'],
    ['POST', '/contact',           'ContactController',    'store'],
    ['GET',  '/reseller-register', 'ResellerController',   'index'],
    ['POST', '/reseller-register', 'ResellerController',   'store'],
    ['GET',  '/privacy-policy',    'LegalController',      'privacyPolicy'],
    ['GET',  '/terms-of-use',      'LegalController',      'termsOfUse'],

    // Admin Portal
    ['GET',  '/admin/login',             'Admin\AuthController',      'showLogin'],
    ['POST', '/admin/login',             'Admin\AuthController',      'login'],
    ['POST', '/admin/logout',            'Admin\AuthController',      'logout'],
    ['GET',  '/admin',                   'Admin\DashboardController', 'index'],
    ['GET',  '/admin/products',          'Admin\ProductController',   'index'],
    ['GET',  '/admin/products/create',   'Admin\ProductController',   'create'],
    ['POST', '/admin/products/store',    'Admin\ProductController',   'store'],
    ['POST', '/admin/products/reorder',  'Admin\ProductController',   'reorder'],
    ['GET',  '/admin/products/{id}/edit', 'Admin\ProductController',  'edit'],
    ['POST', '/admin/products/{id}/update', 'Admin\ProductController', 'update'],
    ['POST', '/admin/products/{id}/delete', 'Admin\ProductController', 'delete'],
    ['GET',  '/admin/leads',                        'Admin\LeadController',      'index'],
    ['POST', '/admin/leads/contact/{id}/status',    'Admin\LeadController',      'updateContactStatus'],
    ['POST', '/admin/leads/contact/{id}/delete',    'Admin\LeadController',      'deleteContact'],
    ['POST', '/admin/leads/reseller/{id}/status',   'Admin\LeadController',      'updateResellerStatus'],
    ['POST', '/admin/leads/reseller/{id}/delete',   'Admin\LeadController',      'deleteReseller'],
    ['GET',  '/admin/leads/export',                 'Admin\LeadController',      'exportCsv'],
    ['GET',  '/admin/about',             'Admin\AboutController',     'edit'],
    ['POST', '/admin/about/update',      'Admin\AboutController',     'update'],
    ['GET',  '/admin/services',          'Admin\ServiceController',   'edit'],
    ['POST', '/admin/services/update',   'Admin\ServiceController',   'update'],
    ['GET',  '/admin/legal',             'Admin\LegalController',     'edit'],
    ['POST', '/admin/legal/update',      'Admin\LegalController',     'update'],
    ['GET',  '/admin/careers',                'Admin\CareerController', 'index'],
    ['GET',  '/admin/careers/create',         'Admin\CareerController', 'create'],
    ['POST', '/admin/careers/store',          'Admin\CareerController', 'store'],
    ['POST', '/admin/careers/reorder',        'Admin\CareerController', 'reorder'],
    ['GET',  '/admin/careers/{id}/edit',      'Admin\CareerController', 'edit'],
    ['POST', '/admin/careers/{id}/update',    'Admin\CareerController', 'update'],
    ['POST', '/admin/careers/{id}/toggle',    'Admin\CareerController', 'toggle'],
    ['POST', '/admin/careers/{id}/delete',    'Admin\CareerController', 'delete'],
    ['GET',  '/admin/settings',          'Admin\SettingController',   'index'],
    ['POST', '/admin/settings/update',   'Admin\SettingController',   'update'],
    ['POST', '/admin/settings/test-mail', 'Admin\SettingController',  'testMail'],

    // API endpoints
    ['GET',  '/api/v1/health',     'Api\HealthController',    'ping'],
    ['GET',  '/api/v1/solutions',  'Api\SolutionController',  'index'],
    ['POST', '/api/v1/contact',    'Api\ContactController',   'store'],
];
