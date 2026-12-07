<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\User;
use App\Repository\AreaRepository;
use App\Service\UserDetailsQrCodeGenerator;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Requirement\Requirement;

#[Route('/user_details/{uuid}', name: 'user_details_by_digital_card_id', requirements: ['uuid' => Requirement::UUID_V4])]
final class UserDetailsByDigitalCardIdController extends AbstractController
{
    public function __construct(
        private readonly UserDetailsQrCodeGenerator $qrCodeGenerator,
        private readonly AreaRepository $areaRepository,
    ) {
    }

    public function __invoke(
        #[MapEntity(mapping: ['uuid' => 'digitalCardId'])]
        User $user,
    ): Response {
        $qrCode = $this->qrCodeGenerator->generate($user->digitalCardId);

        if (
            $this->isGranted(User::ROLE_INSTRUCTOR)
            && !$user->getAreaBans()->isEmpty()
        ) {
            $this->addFlash('warning', 'Verbot für einige Bereiche ausgesprochen, bitte beachten!');
        }

        return $this->render('user_details_by_digital_card_id/index.html.twig', [
            'user' => $user,
            'areas' => $this->areaRepository->findBy([], orderBy: ['name' => 'ASC']),
            'qrCode' => $qrCode,
        ]);
    }
}
