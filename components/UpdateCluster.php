<?php namespace Initbiz\CumulusPlus\Components;

use Lang;
use Flash;
use Input;
use Redirect;
use Cms\Classes\Page;
use System\Models\File;
use Cms\Classes\ComponentBase;
use RainLab\Location\Models\Country;
use Initbiz\CumulusCore\Classes\Helpers;
use October\Rain\Exception\AjaxException;
use Initbiz\CumulusCore\Models\GeneralSettings;

class UpdateCluster extends ComponentBase
{
    use \Initbiz\CumulusCore\Traits\CumulusComponentProperties;

    public function componentDetails()
    {
        return [
            'name' => 'initbiz.cumulusplus::lang.components.update_cluster.name',
            'description' => 'initbiz.cumulusplus::lang.components.update_cluster.description'
        ];
    }

    public function defineProperties()
    {
        return $this->defineClusterUniq() + [
            'redirect' => [
                'title'       => 'initbiz.cumulusplus::lang.update_cluster.redirect_title',
                'type'        => 'dropdown',
                'default'     => ''
            ],
            'redirectClusterProperty' => [
                'title'       => 'initbiz.cumulusplus::lang.update_cluster.redirect_cluter_property',
                'default'     => 'cluster'
            ],
        ];
    }

    public function getRedirectOptions()
    {
        return [''=>'- refresh page -', '0' => '- no redirect -'] + Page::sortBy('baseFileName')->lists('baseFileName', 'baseFileName');
    }

    public function onRun()
    {
        $this->addCss(['~/plugins/initbiz/cumulusplus/assets/less/settings.less']);

        $this->page['cluster'] = Helpers::getCluster();
        $this->page['countries'] = Country::all()->pluck('name', 'id');
    }

    public function onCheckUsernameUniqueness()
    {
        $options = post();
        $username = $options['username'];

        $cluster = Helpers::getCluster();

        $usernameUnique = Helpers::usernameUnique($username, $cluster->slug);

        if ($usernameUnique) {
            $result = '<p>' . Lang::get('initbiz.cumulusplus::lang.update.username_unique') . '</p>';
        } else {
            $result = '<p>' . Lang::get('initbiz.cumulusplus::lang.update.username_not_unique') . '</p>';
        }

        return [ '#username-unique-status' => $result ];
    }

    /**
     * Update cluster data
     */
    public function onUpdate()
    {
        $cluster = Helpers::getCluster();

        if (!$cluster->canEnterFeature('initbiz.cumulusplus.cluster_settings')) {
            Flash::error(Lang::get('initbiz.cumulusplus::lang.update.saving_failed'));
            return Redirect::refresh();
        }

        // TODO These roles aren't used
        $rules = [
            'name'        => 'required|between:4,255',
            'username'    => 'required|between:4,255|alpha_dash|unique:initbiz_cumuluscore_clusters,username,' . $cluster->id,
            'email'       => 'between:6,255|email',
            'logo'        => 'image',
            'remove_logo' => 'boolean',
        ];

        foreach ($cluster->getFillable() as $field) {
            $cluster->$field = post($field);
        }

        $cluster->save();

        $form = Input::all();
        try {
            if (isset($form['logo'])) {
                $logo = (new File())->fromPost($form['logo']);
                $cluster->logo()->add($logo);
            } elseif (!empty($form['remove_logo'])) {
                $logo = $cluster->logo()->first();
                if ($logo) {
                    $cluster->logo()->remove($logo);
                }
            }
        } catch (\Exception $e) {
            throw new AjaxException($e);
        }

        Flash::success(Lang::get('initbiz.cumulusplus::lang.update.saving_succeed'));

        $redirectClusterProperty = $this->property('redirectClusterProperty') ?? 'cluster';

        $redirectProperty = $this->property('redirect');

        if (GeneralSettings::get('enable_usernames_in_urls')) {
            $redirectUrl = $this->pageUrl($redirectProperty, [$redirectClusterProperty => $cluster->username]);
        } else {
            $redirectUrl = $this->pageUrl($redirectProperty, [$redirectClusterProperty => $cluster->slug]);
        }

        return Redirect::to($redirectUrl);
    }
}
