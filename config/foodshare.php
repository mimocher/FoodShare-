<?php
return ['allow_paid'=>env('FOODSHARE_ALLOW_PAID','0'),'team'=>array (
  0 => 
  array (
    'prenom' => 'Chahd',
    'nom' => 'Boussak',
    'role' => 'Project Lead & Full-Stack Developer',
    'photo' => NULL,
    'url' => NULL,
  ),
  1 => 
  array (
    'prenom' => 'El Mahdi',
    'nom' => 'Zellal',
    'role' => 'Back-End Developer & Database Specialist',
    'photo' => NULL,
    'url' => NULL,
  ),
  2 => 
  array (
    'prenom' => 'Marwa',
    'nom' => 'Cherki',
    'role' => 'Front-End Developer & UI/UX Designer',
    'photo' => NULL,
    'url' => NULL,
  ),
  3 => 
  array (
    'prenom' => 'Mohammed',
    'nom' => 'Zoulou',
    'role' => 'Cybersecurity & Network Specialist',
    'photo' => NULL,
    'url' => NULL,
  ),
),'contact'=>['enabled'=>env('FOODSHARE_CONTACT_ENABLED',false),'to'=>env('FOODSHARE_CONTACT_TO',''),'from'=>env('FOODSHARE_CONTACT_FROM','')]];
