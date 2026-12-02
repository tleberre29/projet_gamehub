<?php

namespace App\Controller\Admin;

use App\Entity\Soiree;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class SoireeCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Soiree::class;
    }

    
    public function configureFields(string $pageName): iterable
    {
        return [
            TextField::new('nom_soiree', 'Nom de la soirée'),
            DateTimeField::new('date_soiree', 'Date de la soirée'),
            IntegerField::new('max_participants', 'Nombre maximum de participants'),
            AssociationField::new('est_joue', 'Jeu'),
        ];
    }
    
}
