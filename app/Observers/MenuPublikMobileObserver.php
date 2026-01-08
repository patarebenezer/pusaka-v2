<?php

namespace App\Observers;

use App\Models\MenuPublikMobile;

class MenuPublikMobileObserver
{
    /**
     * Handle the MenuPublikMobile "created" event.
     *
     * @param  \App\Models\MenuPublikMobile  $menuPublikMobile
     * @return void
     */
    public function created(MenuPublikMobile $menuPublikMobile)
    {
        $sequence = MenuPublikMobile::query()
            ->where('kategori_layanan_id', request('kategori_layanan_id'))
            ->where('status_publish', true)
            ->when(request('parent_id'), function ($q) {

                return $q->where('parent_id', request('parent_id'));
            }, function ($q) {

                return $q->whereNull('parent_id');
            })
            ->orderBy('nomor_urutan', 'ASC')
            ->count();

        $menuPublikMobile->nomor_urutan = ($sequence+1);
    }

    /**
     * Handle the MenuPublikMobile "updated" event.
     *
     * @param  \App\Models\MenuPublikMobile  $menuPublikMobile
     * @return void
     */
    public function updated(MenuPublikMobile $menuPublikMobile)
    {
        //
    }

    /**
     * Handle the MenuPublikMobile "deleted" event.
     *
     * @param  \App\Models\MenuPublikMobile  $menuPublikMobile
     * @return void
     */
    public function deleted(MenuPublikMobile $menuPublikMobile)
    {
        //
    }

    /**
     * Handle the MenuPublikMobile "restored" event.
     *
     * @param  \App\Models\MenuPublikMobile  $menuPublikMobile
     * @return void
     */
    public function restored(MenuPublikMobile $menuPublikMobile)
    {
        //
    }

    /**
     * Handle the MenuPublikMobile "force deleted" event.
     *
     * @param  \App\Models\MenuPublikMobile  $menuPublikMobile
     * @return void
     */
    public function forceDeleted(MenuPublikMobile $menuPublikMobile)
    {
        //
    }
}
