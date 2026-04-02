<?php

namespace Azuriom\Plugin\PscLink\Providers;

use Azuriom\Extensions\Plugin\BasePluginServiceProvider;
use Azuriom\Plugin\PscLink\Models\PscLinkPayment;
use Azuriom\Plugin\PscLink\Payment\PscLinkMethod;
use Azuriom\Plugin\Shop\Payment\PaymentManager;

class PscLinkServiceProvider extends BasePluginServiceProvider
{
    public function register(): void
    {
        $this->registerMiddlewares();
    }

    public function boot(): void
    {
        $this->loadViews();
        $this->loadTranslations();
        $this->loadMigrations();
        $this->registerRouteDescriptions();
        $this->registerAdminNavigation();

        if ($this->app->bound(PaymentManager::class)) {
            $this->app->make(PaymentManager::class)
                ->registerPaymentMethod('psclink', PscLinkMethod::class);
        }
    }

    protected function routeDescriptions(): array
    {
        return [
            'psclink.pending' => trans('psclink::messages.title'),
        ];
    }

    protected function adminNavigation(): array
    {
        $pendingCount = PscLinkPayment::where('status', 'pending')->count();

        return [
            'psclink' => [
                'name'  => trans('psclink::admin.nav.title').($pendingCount > 0 ? ' ('.$pendingCount.')' : ''),
                'type'  => 'dropdown',
                'icon'  => 'bi bi-credit-card-2-front',
                'route' => 'psclink.admin.*',
                'items' => [
                    'psclink.admin.config' => [
                        'name' => trans('psclink::admin.nav.config'),
                    ],
                    'psclink.admin.pending' => [
                        'name' => trans('psclink::admin.nav.pending') . ' (' . PscLinkPayment::where('status', 'pending')->count() . ')',
                    ],
                    'psclink.admin.approved' => [
                        'name' => trans('psclink::admin.nav.approved') . ' (' . PscLinkPayment::where('status', 'approved')->count() . ')',
                    ],
                    'psclink.admin.denied' => [
                        'name' => trans('psclink::admin.nav.denied') . ' (' . PscLinkPayment::where('status', 'denied')->count() . ')',
                    ],
                ],
            ],
        ];
    }
}
