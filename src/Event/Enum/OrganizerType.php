<?php

namespace App\Event\Enum;

enum OrganizerType: string
{

    case ADMINISTRATOR = "administrator";   // Verwaltung, Rechte
    case MEMBER = "member";                 // Standard-Mitglied
    case DRIVER = "driver";                 // Transport, Fahrdienste
    case CONTROLLER = "controller";         // Finanzen, Budgetüberwachung
    case PROMOTER = "promoter";             // Werbung, Social Media
    case DESIGNER = "designer";             // Layout, Plakate, Deko
    case MUSICIAN = "musician";             // Künstlerische Mitwirkung
    case TECHNICIAN = "technician";         // Bühne, Ton, Licht, IT
    case CATERER = "caterer";               // Essen, Getränke, Bar
    case SECURITY = "security";             // Aufsicht, Einlass
    case MODERATOR = "moderator";           // Ansagen, Programmführung
    case PHOTOGRAPHER = "photographer";     // Foto & Video
    case LOGISTIC = "logistic";             // Material & Transport
    case TREASURER = "treasurer";           // Kasse, Abrechnung
    case SUPPORTER = "supporter";           // Springer, Helfer
    case COORDINATOR = "coordinator";       // Schnittstelle, Planung, Abstimmung
    case VOLUNTEER = "volunteer";           // Helfer
    case HOST = "host";                     // Begrüßung, Betreuung von Gästen
    case SPEAKER = "speaker";               // Redner, Präsentationen
    case ARTIST = "artist";                 // Auftritte außerhalb Musik (z. B. Theater, Malerei)
    case WRITER = "writer";                 // Texte, Presse, Blog, Newsletter
    case ARCHIVIST = "archivist";           // Dokumentation, Nachbereitung, Archiv
    case MEDIC = "medic";                   // Erste Hilfe, Sanitätsdienst

}