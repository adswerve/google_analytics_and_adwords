<?php

namespace Adswerve\GoogleAnalyticsAndAdwords\Controller;

use Adswerve\GoogleAnalyticsAndAdwords\Domain\Repository\ServiceRepository;
use Adswerve\GoogleAnalyticsAndAdwords\Evaluation\ServiceIdEvaluation;
use TYPO3\CMS\Extbase\Mvc\Controller\ActionController;

/**
 * Class ServiceController
 *
 * @package Adswerve\GoogleAnalyticsAndAdwords\Controller
 */
class GoogleAnalyticsAndAdwordsController extends ActionController
{
    /**
     * @var ServiceRepository
     */
    private $serviceRepository;

    /**
     * Inject the service repository
     *
     * @param \Adswerve\GoogleAnalyticsAndAdwords\Domain\Repository\ServiceRepository $serviceRepository
     */
    public function injectServiceRepository(ServiceRepository $serviceRepository)
    {
        $this->serviceRepository = $serviceRepository;
    }

    /**
     * List Action
     *
     * @return void
     */
    public function listAction()
    {
        $allServices = $this->serviceRepository->findAll();
        $validServices = [];
        $validServiceIds = [];

        foreach ($allServices as $service) {
            $serviceId = trim((string)$service->getServiceId());
            if (ServiceIdEvaluation::isValid($serviceId)) {
                $validServices[] = $service;
                $validServiceIds[] = $serviceId;
            }
        }

        $this->view->assign('services', $validServices);
        $this->view->assign(
            'serviceIdsJson',
            json_encode($validServiceIds, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?: '[]'
        );
    }
}
