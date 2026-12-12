<?php
/**
 * Polish Abroad bilingual content, written for Elcomware Studio's Harbour vocabulary.
 * Text is taken from the reviewed Polish Abroad proposal site; Polish copy still needs a
 * native-speaker review by Polish Abroad before launch. Details marked "to be confirmed"
 * (class times, fees, venues, policy files) must come from the organisation.
 */
defined('ABSPATH') || exit;
require_once __DIR__.'/components.php';

/** Photo albums for the Gallery page. Files live in media/gallery/ and are filed under "Gallery" in Media folders. */
function pa_gallery_albums(): array {
    return [
        'independence-day-2022'=>['count'=>8,'title'=>['Polish Independence Day','Narodowe Święto Niepodległości'],'when'=>['November 2022','Listopad 2022'],
            'alt'=>['Saturday School pupils at the Polish Independence Day celebration','Uczniowie szkoły sobotniej podczas obchodów Święta Niepodległości'],'credit'=>'Polish Abroad Saturday School website. Photo: Robert Posłuszny.'],
        'reading-break-2022'=>['count'=>8,'title'=>['Reading break','Przerwa na czytanie'],'when'=>['October 2022','Październik 2022'],
            'alt'=>['Children reading and playing chess at Saturday School','Dzieci czytają i grają w szachy w szkole sobotniej'],'credit'=>'Polish Abroad Saturday School website.'],
        'school-year-start-2022'=>['count'=>5,'title'=>['Start of the school year','Początek roku szkolnego'],'when'=>['September 2022','Wrzesień 2022'],
            'alt'=>['Families at the start of the Saturday School year','Rodziny na rozpoczęciu roku w szkole sobotniej'],'credit'=>'Polish Abroad Saturday School website.'],
        'community'=>['count'=>3,'title'=>['Community moments','Chwile społeczności'],'when'=>['2015–2016','2015–2016'],
            'alt'=>['Polish Abroad families and volunteers together','Rodziny i wolontariusze Polish Abroad razem'],'credit'=>'Polish Abroad website.'],
    ];
}

function pa_media_catalogue(): array {
    $fb='Polish Abroad, public Facebook post (accessed 11 Dec 2026). Replace with approved original before launch.';
    $web='Polish Abroad website photo library (photo-library/ in this repo). Confirm photo consent before launch.';
    $pass='Polish Abroad Saturday School website (photo-library/saturday-school). Confirm photo consent before launch.';
    $c=[
        // Archive photographs for news and past events (old Polish Abroad sites and attributed partner publications).
        'arch/new-address-holywell'=>['file'=>'archive/new-address-holywell.jpg','title'=>'Holywell building, Bishop Street','alt'=>'The Holywell DiverseCity building on Bishop Street, Derry/Londonderry.','credit'=>'Polish Abroad website, 2015.','folder'=>'News'],
        'arch/end-of-year-2016'=>['file'=>'archive/end-of-year-2016.jpg','title'=>'End of the school year 2016','alt'=>'Saturday School pupils, teachers and families at the end-of-year celebration in a school hall.','credit'=>'Polish Abroad website, June 2016. Confirm photo consent before launch.','folder'=>'Events'],
        'arch/lublin-krakow-2016'=>['file'=>'archive/lublin-krakow-2016.jpg','title'=>'Educational trip to Lublin and Kraków','alt'=>'Pupils and a teacher smiling together on the school trip to Poland.','credit'=>'Polish Abroad website, April 2016. Confirm photo consent before launch.','folder'=>'Events'],
        'arch/glenveagh-2013'=>['file'=>'archive/glenveagh-2013.jpg','title'=>'Saturday School trip to Glenveagh','alt'=>'Children and adults in a rustic wooden shelter at Glenveagh National Park.','credit'=>'Polski Magazyn NI, issue 27, July 2013. Confirm reuse permission before launch.','folder'=>'Events'],
        'arch/moorlough-angling-2013'=>['file'=>'archive/moorlough-angling-2013.jpg','title'=>'Angling day at Moorlough','alt'=>'An angler standing in the water at Moorlough lake.','credit'=>'Polski Magazyn NI, issue 25, May 2013. Confirm reuse permission before launch.','folder'=>'Events'],
        'arch/wosp-2014'=>['file'=>'archive/wosp-2014.jpg','title'=>'School fundraiser for WOŚP','alt'=>'Volunteers and parents holding a sign with the amount raised for the Great Orchestra of Christmas Charity.','credit'=>'Polski Magazyn NI, issue 34, February 2014. Confirm reuse permission before launch.','folder'=>'Events'],
        'arch/out-and-about-2025'=>['file'=>'archive/out-and-about-2025.jpg','title'=>'Out and About project residential','alt'=>'Participants from several community organisations at the Out and About residential, holding a thank-you sign for project funders.','credit'=>'Ireland Live / Derry Now, September 2025. Confirm reuse permission before launch.','folder'=>'News'],
        'arch/community-meeting-2015'=>['file'=>'archive/community-meeting-2015.jpg','title'=>'Community meeting, 2015','alt'=>'Polish Abroad representatives with community and civic leaders outside a historic stone building.','credit'=>'Derry Now, July 2015. Confirm reuse permission before launch.','folder'=>'Community'],
        'arch/workshop-council'=>['file'=>'archive/workshop-council.jpg','title'=>'Craft workshop','alt'=>'Children and a volunteer making crafts at a table covered with paper and decorations.','credit'=>'Derry City and Strabane District Council community directory, 2017. Confirm reuse permission before launch.','folder'=>'Community'],
        // Optional cinematic hero film. Drop media/hero/hero-loop.mp4 (H.264, muted, 10–20 s loop, ≤ 8 MB, 1920×1080)
        // into this folder and re-run 02-content.php: the home hero switches to video, with hero-1 as poster and fallback.
        'logo'=>['file'=>'polish-abroad-logo.png','title'=>'Polish Abroad logo','alt'=>'Polish Abroad','credit'=>'Polish Abroad current logo.','folder'=>'Brand'],
        'hero-1'=>['file'=>'community-day.jpg','title'=>'Polish Abroad community day',
            'alt'=>'Families, children and volunteers gather outdoors with Polish Abroad and Saturday School banners and balloons.','credit'=>$web,'folder'=>'Community'],
        'hero-2'=>['file'=>'end-of-year.jpg','title'=>'End of the Saturday School year',
            'alt'=>'Saturday School pupils, parents and teachers together in the school hall at the end of the year.','credit'=>$web,'folder'=>'Saturday School'],
        'hero-3'=>['file'=>'independence-day.jpg','title'=>'Polish Independence Day celebration',
            'alt'=>'Pupils in traditional and historical costume perform on stage beneath the Polish flag.','credit'=>$pass.' Photo: Robert Posłuszny.','folder'=>'Events'],
        'community'=>['file'=>'community-group.jpg','title'=>'Polish Abroad families and volunteers',
            'alt'=>'A large group of Polish Abroad families, children and volunteers in front of the organisation’s banners.','credit'=>$web,'folder'=>'Community'],
        'school'=>['file'=>'reading-break.jpg','title'=>'Reading break at Saturday School',
            'alt'=>'Children and parents sit in a circle while a teacher reads a Polish picture book aloud.','credit'=>$pass,'folder'=>'Saturday School'],
        'award'=>['file'=>'community-achievement.jpg','title'=>'Saturday School family at a Christmas card competition award',
            'alt'=>'A Polish Abroad family holding an award certificate at the Polish Consulate Christmas card competition.','credit'=>$fb,'folder'=>'Saturday School'],
        'card'=>['file'=>'school-creative-work.jpg','title'=>'Saturday School pupil’s Christmas card',
            'alt'=>'A colourful Christmas card made by a Polish Abroad Saturday School pupil.','credit'=>$fb,'folder'=>'Saturday School'],
    ];
    // Optional hero film files (kept out of the public repo until photo consent is confirmed):
    // hero-loop.mp4 (wide), hero-loop-mobile.mp4 (portrait, phones), hero-poster.jpg (first frame).
    $film='Polish Abroad Saturday School story film, made from archive photographs. Confirm consent for every pupil shown before launch.';
    foreach (['hero-video'=>'hero-loop.mp4','hero-video-mobile'=>'hero-loop-mobile.mp4','hero-poster'=>'hero-poster.jpg'] as $k=>$f) {
        if (is_file(__DIR__.'/media/hero/'.$f)) { $c[$k]=['file'=>'hero/'.$f,'title'=>'Polish Abroad hero film','alt'=>'','credit'=>$film,'folder'=>'Brand']; }
    }
    return $c;
}

/** [en, pl] pairs keep both languages side by side for reviewers. */
function pa_t(array $pair,string $lang): string { return $pair[$lang==='pl'?1:0]; }

function pa_content(): array {
    $p=static fn(array $title,array $slug,array $excerpt,array $extra=[]):array=>array_merge(
        ['title'=>['en'=>$title[0],'pl'=>$title[1]],'slug'=>['en'=>$slug[0],'pl'=>$slug[1]],'excerpt'=>['en'=>$excerpt[0],'pl'=>$excerpt[1]]],$extra);
    return [
    'pages'=>[
        'home'=>$p(['Home','Strona główna'],['home','strona-glowna'],['Polish community charity in Derry/Londonderry: Polish Saturday School, information and support, and community events, in English and Polish.','Polska organizacja charytatywna w Derry/Londonderry: szkoła sobotnia, informacja i wsparcie oraz wydarzenia społeczności, po polsku i po angielsku.']),
        'about'=>$p(['About us','O nas'],['about','o-nas'],['Our history, mission, team and volunteers.','Nasza historia, misja, zespół i wolontariusze.'],['image'=>'community']),
        'work'=>$p(['Our work','Nasze działania'],['our-work','nasze-dzialania'],['Activities and projects that connect our community.','Działania i projekty, które łączą naszą społeczność.']),
        'school'=>$p(['Saturday School','Szkoła sobotnia'],['saturday-school','szkola-sobotnia'],
            ['Polish language, culture and friendship for children and young people, every Saturday.','Język polski, kultura i przyjaźnie dla dzieci i młodzieży w każdą sobotę.'],
            ['parent'=>'work','order'=>1,'template'=>'programme-detail','image'=>'school']),
        'support'=>$p(['Community information and support','Informacja i wsparcie'],['community-support','wsparcie'],
            ['Help to find information, access services and understand your rights.','Pomoc w znalezieniu informacji, dostępie do usług i poznaniu swoich praw.'],
            ['parent'=>'work','order'=>2,'template'=>'programme-detail','image'=>'arch/community-meeting-2015']),
        'community'=>$p(['Community life and volunteering','Życie społeczności i wolontariat'],['community-life','zycie-spolecznosci'],
            ['Events, celebrations and ways to take part in local life.','Wydarzenia, święta i sposoby na udział w życiu lokalnym.'],
            ['parent'=>'work','order'=>3,'template'=>'programme-detail','image'=>'community']),
        'project'=>$p(['Stronger for Tomorrow','Stronger for Tomorrow'],['stronger-for-tomorrow','stronger-for-tomorrow'],
            ['Our capacity-building project, supported through Dormant Assets NI.','Nasz projekt rozwoju organizacji, wspierany przez Dormant Assets NI.'],
            ['parent'=>'work','order'=>4,'template'=>'programme-detail','image'=>'arch/out-and-about-2025']),
        'news'=>$p(['News','Aktualności'],['news','aktualnosci'],['Stories and updates from our community.','Historie i informacje z naszej społeczności.']),
        'events'=>$p(['Events','Wydarzenia'],['events','wydarzenia'],['Community events and how to take part.','Wydarzenia społeczności i jak wziąć w nich udział.']),
        'gallery'=>$p(['Gallery','Galeria'],['gallery','galeria'],['Photographs from our school and community events.','Zdjęcia z życia szkoły i wydarzeń społeczności.']),
        'involved'=>$p(['Take part','Działaj z nami'],['take-part','dzialaj-z-nami'],['Volunteer, partner with us or support our work.','Zostań wolontariuszem, współpracuj z nami lub wesprzyj nasze działania.']),
        'volunteer'=>$p(['Volunteer enquiry','Zgłoszenie wolontariusza'],['volunteer','wolontariat'],['Tell us how you would like to help.','Napisz, jak chcesz pomóc.'],['parent'=>'involved','form_id'=>'youth.contact-volunteer']),
        'give'=>$p(['Support our work','Wesprzyj nas'],['support-us','wesprzyj-nas'],['Ways to support Polish Abroad.','Jak wesprzeć Polish Abroad.']),
        'contact'=>$p(['Enquiries','Zapytania'],['enquiries','zapytania'],['Questions about the school, activities or volunteering.','Pytania o szkołę, działania lub wolontariat.'],['form_id'=>'youth.contact']),
        'policies'=>$p(['Policies and safeguarding','Zasady i ochrona dzieci'],['policies','zasady'],['Our safeguarding commitment and organisation policies.','Nasze zobowiązania dotyczące ochrony dzieci i zasady organizacji.']),
        'privacy'=>$p(['Privacy and cookies','Prywatność i pliki cookie'],['privacy','prywatnosc'],['How we handle your information.','Jak przetwarzamy Twoje dane.']),
        'accessibility'=>$p(['Accessibility','Dostępność'],['accessibility','dostepnosc'],['How we make this website usable for more people.','Jak dbamy o dostępność tej strony.']),
    ],
    'posts'=>[
        'card-competition'=>['kind'=>'news','date'=>'2026-12-05 10:00:00','image'=>'award',
            'title'=>['en'=>'Saturday School pupils recognised in the Consulate’s Christmas card competition','pl'=>'Uczniowie szkoły sobotniej wyróżnieni w konkursie Konsulatu na kartkę świąteczną'],
            'slug'=>['en'=>'christmas-card-competition','pl'=>'konkurs-na-kartke-swiateczna'],
            'excerpt'=>['en'=>'Our pupils’ Christmas cards were recognised in a competition organised by the Polish Consulate in Belfast.','pl'=>'Kartki świąteczne naszych uczniów zostały docenione w konkursie zorganizowanym przez Konsulat RP w Belfaście.'],
            'body'=>['en'=>['Pupils from the Polish Abroad Saturday School took part in the Christmas card competition organised by the Polish Consulate in Belfast, and their work was recognised by the organisers.','Congratulations to every pupil who took part, and thank you to the families and teachers who encouraged them. Creative projects like this help children use Polish, share traditions and feel proud of what they make.'],
                     'pl'=>['Uczniowie Szkoły Sobotniej Polish Abroad wzięli udział w konkursie na kartkę świąteczną zorganizowanym przez Konsulat RP w Belfaście, a ich prace zostały docenione przez organizatorów.','Gratulujemy wszystkim uczestnikom i dziękujemy rodzinom oraz nauczycielom za wsparcie. Takie projekty pomagają dzieciom używać języka polskiego, dzielić się tradycjami i być dumnymi ze swojej pracy.']],
            'note'=>['Based on Polish Abroad’s public Facebook post. Final wording to be approved by Polish Abroad.','Na podstawie publicznego wpisu Polish Abroad na Facebooku. Ostateczną treść zatwierdzi Polish Abroad.']],
        'new-website'=>['kind'=>'news','date'=>'2026-12-01 10:00:00','image'=>'hero-1',
            'title'=>['en'=>'A new website for Polish Abroad','pl'=>'Nowa strona internetowa Polish Abroad'],
            'slug'=>['en'=>'a-new-website','pl'=>'nowa-strona'],
            'excerpt'=>['en'=>'As part of Stronger for Tomorrow, we are building a bilingual website our volunteers can keep up to date.','pl'=>'W ramach projektu Stronger for Tomorrow tworzymy dwujęzyczną stronę, którą nasi wolontariusze będą mogli łatwo aktualizować.'],
            'body'=>['en'=>['Stronger for Tomorrow is helping Polish Abroad strengthen its digital capacity. A new bilingual website is one of the first steps.','The site will make it easier for families to find Saturday School information, for the community to see what is happening, and for volunteers to publish news and events in English and Polish.'],
                     'pl'=>['Projekt Stronger for Tomorrow pomaga Polish Abroad rozwijać kompetencje cyfrowe. Nowa dwujęzyczna strona to jeden z pierwszych kroków.','Dzięki niej rodziny łatwiej znajdą informacje o szkole sobotniej, społeczność zobaczy, co się dzieje, a wolontariusze opublikują aktualności i wydarzenia po polsku i po angielsku.']],
            'note'=>['Sample article for review. Not yet published by Polish Abroad.','Przykładowy artykuł do przeglądu. Jeszcze nieopublikowany przez Polish Abroad.']],
        'community-meet-up'=>['kind'=>'events','date'=>'2026-12-02 10:00:00','image'=>'community',
            'title'=>['en'=>'Community meet-up','pl'=>'Spotkanie społeczności'],
            'slug'=>['en'=>'community-meet-up','pl'=>'spotkanie-spolecznosci'],
            'excerpt'=>['en'=>'Date and venue to be confirmed.','pl'=>'Data i miejsce do potwierdzenia.'],
            'event'=>['en'=>['To be confirmed','To be confirmed','Free, all welcome'],'pl'=>['Do potwierdzenia','Do potwierdzenia','Wstęp wolny, zapraszamy wszystkich']],
            'body'=>['en'=>['Meet other families and neighbours, hear about the Saturday School and find out how to get involved in Polish Abroad’s activities.'],
                     'pl'=>['Poznaj inne rodziny i sąsiadów, dowiedz się więcej o szkole sobotniej i o tym, jak włączyć się w działania Polish Abroad.']],
            'note'=>['Sample event showing the events layout. Real dates will be added by volunteers.','Przykładowe wydarzenie pokazujące układ. Prawdziwe terminy dodadzą wolontariusze.']],
        'independence-day-2022'=>['kind'=>'past','date'=>'2022-11-12 10:00:00','image'=>'gallery/independence-day-2022-1',
            'title'=>['en'=>'Polish Independence Day at the Saturday School','pl'=>'Narodowe Święto Niepodległości w szkole sobotniej'],
            'slug'=>['en'=>'independence-day-2022','pl'=>'swieto-niepodleglosci-2022'],
            'excerpt'=>['en'=>'Pupils, families and teachers marked Polish Independence Day with songs, poems and a school celebration.','pl'=>'Uczniowie, rodziny i nauczyciele uczcili Narodowe Święto Niepodległości piosenkami, wierszami i szkolną uroczystością.'],
            'event'=>['en'=>['November 2022','Saturday School, Derry/Londonderry','Pupils and families'],'pl'=>['Listopad 2022','Szkoła sobotnia, Derry/Londonderry','Uczniowie i rodziny']],
            'body'=>['en'=>['Every November the Saturday School marks Polish Independence Day. Pupils prepare songs and poems, and families join the celebration.','See the photographs in our gallery.'],
                     'pl'=>['Co roku w listopadzie szkoła sobotnia obchodzi Narodowe Święto Niepodległości. Uczniowie przygotowują piosenki i wiersze, a rodziny dołączają do świętowania.','Zobacz zdjęcia w naszej galerii.']],
            'note'=>['Past event, based on photographs from the Saturday School website. Wording to be approved by Polish Abroad.','Minione wydarzenie, na podstawie zdjęć ze strony szkoły sobotniej. Treść zatwierdzi Polish Abroad.']],
        'school-year-2022'=>['kind'=>'past','date'=>'2022-09-10 10:00:00','image'=>'gallery/school-year-start-2022-1',
            'title'=>['en'=>'Start of the Saturday School year','pl'=>'Rozpoczęcie roku w szkole sobotniej'],
            'slug'=>['en'=>'school-year-start-2022','pl'=>'rozpoczecie-roku-2022'],
            'excerpt'=>['en'=>'Families gathered to welcome pupils back for a new year of Polish lessons.','pl'=>'Rodziny spotkały się, aby powitać uczniów w nowym roku nauki języka polskiego.'],
            'event'=>['en'=>['September 2022','Saturday School, Derry/Londonderry','Pupils and families'],'pl'=>['Wrzesień 2022','Szkoła sobotnia, Derry/Londonderry','Uczniowie i rodziny']],
            'body'=>['en'=>['The school year began with a welcome for new and returning pupils and their families.','See the photographs in our gallery.'],
                     'pl'=>['Rok szkolny rozpoczął się powitaniem nowych i powracających uczniów oraz ich rodzin.','Zobacz zdjęcia w naszej galerii.']],
            'note'=>['Past event, based on photographs from the Saturday School website. Wording to be approved by Polish Abroad.','Minione wydarzenie, na podstawie zdjęć ze strony szkoły sobotniej. Treść zatwierdzi Polish Abroad.']],
        'out-and-about-2025'=>['kind'=>'news','date'=>'2025-09-03 10:00:00','image'=>'arch/out-and-about-2025',
            'title'=>['en'=>'Polish Abroad joins the Out and About residential','pl'=>'Polish Abroad na wyjeździe projektu Out and About'],
            'slug'=>['en'=>'out-and-about-residential-2025','pl'=>'wyjazd-out-and-about-2025'],
            'excerpt'=>['en'=>'Polish Abroad took part in a residential with other local community groups as part of the Out and About project.','pl'=>'Polish Abroad wzięło udział w wyjeździe z innymi lokalnymi grupami w ramach projektu Out and About.'],
            'body'=>['en'=>['Polish Abroad was one of several community organisations that took part in a residential run by the Out and About project, reported by Derry Now in September 2025.', 'Residentials like this help groups share experience, build friendships across communities and plan work together.'],'pl'=>['Polish Abroad było jedną z kilku organizacji społecznych, które wzięły udział w wyjeździe projektu Out and About, o czym we wrześniu 2025 roku pisał Derry Now.', 'Takie wyjazdy pomagają grupom wymieniać się doświadczeniem, budować przyjaźnie między społecznościami i wspólnie planować działania.']],
            'note'=>['Based on public reporting by Derry Now (Ireland Live), September 2025. Wording to be approved by Polish Abroad.', 'Na podstawie publikacji Derry Now (Ireland Live), wrzesień 2025. Treść zatwierdzi Polish Abroad.']],
        'enrolment-2023'=>['kind'=>'news','date'=>'2023-08-31 10:00:00','image'=>'gallery/school-year-start-2022-2',
            'title'=>['en'=>'Enrolment open for the new Saturday School year','pl'=>'Zapisy na nowy rok w szkole sobotniej'],
            'slug'=>['en'=>'saturday-school-enrolment','pl'=>'zapisy-szkola-sobotnia'],
            'excerpt'=>['en'=>'Families can now register children for the new year at the Polish Abroad Saturday School.','pl'=>'Rodziny mogą już zapisywać dzieci na nowy rok w Szkole Sobotniej Polish Abroad.'],
            'body'=>['en'=>['Registration is open for the new Saturday School year. Classes help children and young people learn Polish, explore Polish culture and make friends.', 'To ask about places and age groups, email info@polishabroad.co.uk or use the contact form on this website.'],'pl'=>['Trwają zapisy na nowy rok w szkole sobotniej. Zajęcia pomagają dzieciom i młodzieży uczyć się języka polskiego, poznawać polską kulturę i nawiązywać przyjaźnie.', 'Aby zapytać o wolne miejsca i grupy wiekowe, napisz na info@polishabroad.co.uk lub skorzystaj z formularza kontaktowego.']],
            'note'=>['Archive item based on the earlier Polish Abroad websites. Wording to be approved by Polish Abroad.', 'Wpis archiwalny na podstawie wcześniejszych stron Polish Abroad. Treść zatwierdzi Polish Abroad.']],
        'new-address-2015'=>['kind'=>'news','date'=>'2015-10-01 10:00:00','image'=>'arch/new-address-holywell',
            'title'=>['en'=>'Our new address: Holywell DiverseCity on Bishop Street','pl'=>'Nasz nowy adres: Holywell DiverseCity przy Bishop Street'],
            'slug'=>['en'=>'new-address-holywell','pl'=>'nowy-adres-holywell'],
            'excerpt'=>['en'=>'Polish Abroad is now based at the Holywell DiverseCity Community Partnership building in the city centre.','pl'=>'Polish Abroad ma siedzibę w budynku Holywell DiverseCity Community Partnership w centrum miasta.'],
            'body'=>['en'=>['Polish Abroad moved to the Holywell DiverseCity Community Partnership building at 10–14 Bishop Street, Derry/Londonderry BT48 6PW.', 'The building is home to several community organisations, which makes it easier to work with partners and to signpost families to the right help.'],'pl'=>['Polish Abroad przeniosło się do budynku Holywell DiverseCity Community Partnership przy 10–14 Bishop Street, Derry/Londonderry BT48 6PW.', 'W budynku działa kilka organizacji społecznych, co ułatwia współpracę z partnerami i kierowanie rodzin do właściwej pomocy.']],
            'note'=>['Archive item based on the earlier Polish Abroad websites. Wording to be approved by Polish Abroad.', 'Wpis archiwalny na podstawie wcześniejszych stron Polish Abroad. Treść zatwierdzi Polish Abroad.']],
        'reading-break-2022'=>['kind'=>'past','date'=>'2022-10-14 10:00:00','image'=>'gallery/reading-break-2022-1',
            'title'=>['en'=>'Reading break at the Saturday School','pl'=>'Przerwa na czytanie w szkole sobotniej'],
            'slug'=>['en'=>'reading-break-2022','pl'=>'przerwa-na-czytanie-2022'],
            'excerpt'=>['en'=>'Pupils swapped lessons for books, games and chess during a reading break.','pl'=>'Uczniowie zamienili lekcje na książki, gry i szachy podczas przerwy na czytanie.'],
            'event'=>['en'=>['October 2022', 'Saturday School, Derry/Londonderry', 'Pupils'],'pl'=>['Październik 2022', 'Szkoła sobotnia, Derry/Londonderry', 'Uczniowie']],
            'body'=>['en'=>['The Saturday School held a reading break, with time for Polish books, board games and chess.', 'Reading for pleasure in Polish helps children keep up the language between lessons. See the photographs in our gallery.'],'pl'=>['W szkole sobotniej odbyła się przerwa na czytanie, z czasem na polskie książki, gry planszowe i szachy.', 'Czytanie po polsku dla przyjemności pomaga dzieciom utrzymać język między lekcjami. Zobacz zdjęcia w naszej galerii.']],
            'note'=>['Archive item based on the earlier Polish Abroad websites. Wording to be approved by Polish Abroad.', 'Wpis archiwalny na podstawie wcześniejszych stron Polish Abroad. Treść zatwierdzi Polish Abroad.']],
        'end-of-year-2016'=>['kind'=>'past','date'=>'2016-06-18 10:00:00','image'=>'arch/end-of-year-2016',
            'title'=>['en'=>'End of the Saturday School year 2015–16','pl'=>'Zakończenie roku szkolnego 2015/2016'],
            'slug'=>['en'=>'end-of-school-year-2016','pl'=>'zakonczenie-roku-2016'],
            'excerpt'=>['en'=>'Pupils, teachers and families celebrated the end of the school year together.','pl'=>'Uczniowie, nauczyciele i rodziny wspólnie świętowali zakończenie roku szkolnego.'],
            'event'=>['en'=>['June 2016', 'Saturday School, Derry/Londonderry', 'Pupils and families'],'pl'=>['Czerwiec 2016', 'Szkoła sobotnia, Derry/Londonderry', 'Uczniowie i rodziny']],
            'body'=>['en'=>['The Saturday School closed its year with a celebration for pupils, teachers and families, with certificates for the children.', 'Thank you to every teacher and volunteer who made the year possible.'],'pl'=>['Szkoła sobotnia zakończyła rok uroczystością dla uczniów, nauczycieli i rodzin, z wręczeniem świadectw.', 'Dziękujemy wszystkim nauczycielom i wolontariuszom, dzięki którym ten rok był możliwy.']],
            'note'=>['Archive item based on the earlier Polish Abroad websites. Wording to be approved by Polish Abroad.', 'Wpis archiwalny na podstawie wcześniejszych stron Polish Abroad. Treść zatwierdzi Polish Abroad.']],
        'lublin-krakow-2016'=>['kind'=>'past','date'=>'2016-04-10 10:00:00','image'=>'arch/lublin-krakow-2016',
            'title'=>['en'=>'Educational trip to Lublin and Kraków','pl'=>'Wycieczka edukacyjna do Lublina i Krakowa'],
            'slug'=>['en'=>'trip-lublin-krakow-2016','pl'=>'wycieczka-lublin-krakow-2016'],
            'excerpt'=>['en'=>'Saturday School pupils travelled to Poland to see Lublin and Kraków.','pl'=>'Uczniowie szkoły sobotniej pojechali do Polski, aby zwiedzić Lublin i Kraków.'],
            'event'=>['en'=>['Spring 2016', 'Lublin and Kraków, Poland', 'Saturday School pupils'],'pl'=>['Wiosna 2016', 'Lublin i Kraków', 'Uczniowie szkoły sobotniej']],
            'body'=>['en'=>['A group from the Saturday School travelled to Poland on an educational trip to Lublin and Kraków.', 'Seeing Polish history and culture first-hand brings classroom learning to life.'],'pl'=>['Grupa ze szkoły sobotniej wyjechała do Polski na wycieczkę edukacyjną do Lublina i Krakowa.', 'Poznawanie polskiej historii i kultury na miejscu ożywia to, czego dzieci uczą się na lekcjach.']],
            'note'=>['Archive item based on the earlier Polish Abroad websites. Wording to be approved by Polish Abroad.', 'Wpis archiwalny na podstawie wcześniejszych stron Polish Abroad. Treść zatwierdzi Polish Abroad.']],
        'wosp-2014'=>['kind'=>'past','date'=>'2014-01-12 10:00:00','image'=>'arch/wosp-2014',
            'title'=>['en'=>'Saturday School fundraiser for the Great Orchestra of Christmas Charity','pl'=>'Szkoła sobotnia gra z Wielką Orkiestrą Świątecznej Pomocy'],
            'slug'=>['en'=>'wosp-fundraiser-2014','pl'=>'wosp-2014'],
            'excerpt'=>['en'=>'The school community raised money for WOŚP together with Polish Anglers NI.','pl'=>'Społeczność szkoły zbierała pieniądze dla WOŚP razem z Polish Anglers NI.'],
            'event'=>['en'=>['January 2014', 'Saturday School, Derry/Londonderry', 'Open to all'],'pl'=>['Styczeń 2014', 'Szkoła sobotnia, Derry/Londonderry', 'Dla wszystkich']],
            'body'=>['en'=>['The Saturday School joined the Great Orchestra of Christmas Charity (WOŚP) with a fundraising event, organised together with Polish Anglers NI, as reported by Polski Magazyn NI.', 'Thank you to everyone who gave and helped on the day.'],'pl'=>['Szkoła sobotnia zagrała z Wielką Orkiestrą Świątecznej Pomocy, organizując zbiórkę razem z Polish Anglers NI, o czym pisał Polski Magazyn NI.', 'Dziękujemy wszystkim, którzy wsparli zbiórkę i pomagali tego dnia.']],
            'note'=>['Based on Polski Magazyn NI, issue 34 (February 2014). Wording to be approved by Polish Abroad.', 'Na podstawie Polskiego Magazynu NI, nr 34 (luty 2014). Treść zatwierdzi Polish Abroad.']],
        'glenveagh-2013'=>['kind'=>'past','date'=>'2013-05-25 10:00:00','image'=>'arch/glenveagh-2013',
            'title'=>['en'=>'Saturday School trip to Glenveagh National Park','pl'=>'Wycieczka szkoły sobotniej do Parku Narodowego Glenveagh'],
            'slug'=>['en'=>'glenveagh-trip-2013','pl'=>'glenveagh-2013'],
            'excerpt'=>['en'=>'Pupils and families spent a day exploring Glenveagh National Park in Donegal.','pl'=>'Uczniowie i rodziny spędzili dzień w Parku Narodowym Glenveagh w Donegal.'],
            'event'=>['en'=>['25 May 2013', 'Glenveagh National Park, Co. Donegal', 'Pupils and families'],'pl'=>['25 maja 2013', 'Park Narodowy Glenveagh, hrabstwo Donegal', 'Uczniowie i rodziny']],
            'body'=>['en'=>['On 25 May 2013 the Saturday School visited Glenveagh National Park in County Donegal for a day outdoors together.', 'School trips give families a chance to get to know each other outside the classroom.'],'pl'=>['25 maja 2013 roku szkoła sobotnia odwiedziła Park Narodowy Glenveagh w hrabstwie Donegal, spędzając razem dzień na świeżym powietrzu.', 'Wycieczki szkolne to okazja, by rodziny lepiej się poznały poza salą lekcyjną.']],
            'note'=>['Based on Polski Magazyn NI, issue 27 (July 2013). Wording to be approved by Polish Abroad.', 'Na podstawie Polskiego Magazynu NI, nr 27 (lipiec 2013). Treść zatwierdzi Polish Abroad.']],
        'moorlough-2013'=>['kind'=>'past','date'=>'2013-03-24 10:00:00','image'=>'arch/moorlough-angling-2013',
            'title'=>['en'=>'Angling day at Moorlough with Polish Anglers NI','pl'=>'Dzień wędkarski nad Moorlough z Polish Anglers NI'],
            'slug'=>['en'=>'moorlough-angling-2013','pl'=>'moorlough-wedkowanie-2013'],
            'excerpt'=>['en'=>'A joint angling event with Polish Anglers NI at Moorlough lake.','pl'=>'Wspólne wydarzenie wędkarskie z Polish Anglers NI nad jeziorem Moorlough.'],
            'event'=>['en'=>['24 March 2013', 'Moorlough', 'Open to all'],'pl'=>['24 marca 2013', 'Moorlough', 'Dla wszystkich']],
            'body'=>['en'=>['On 24 March 2013 Polish Abroad and Polish Anglers NI held a joint angling event at Moorlough.', 'Partnerships with local Polish groups help more people take part in community life.'],'pl'=>['24 marca 2013 roku Polish Abroad i Polish Anglers NI zorganizowały wspólne wydarzenie wędkarskie nad Moorlough.', 'Współpraca z lokalnymi polskimi grupami pomaga większej liczbie osób włączyć się w życie społeczności.']],
            'note'=>['Based on Polski Magazyn NI, issue 25 (May 2013). Wording to be approved by Polish Abroad.', 'Na podstawie Polskiego Magazynu NI, nr 25 (maj 2013). Treść zatwierdzi Polish Abroad.']],
    ],
    ];
}

/* ---------------- Markup helpers built on Harbour's own helpers ---------------- */
function pa_link(array $ctx,string $key,string $label,bool $button=false,string $style=''): string { return ecs_youth_link($ctx['urls'],$key,$label,$button,$style); }
function pa_actions(array $ctx,array $actions): string { return ecs_youth_actions($ctx['urls'],$actions); }
function pa_img(array $ctx,string $key,string $class=''): string {
    $id=(int)($ctx['media'][$key]??0); $url=$id?wp_get_attachment_url($id):''; if (!$url) { return ''; }
    $alt=get_post_meta($id,'_wp_attachment_image_alt',true); $classes=trim('ec-photo '.$class);
    $cap=$ctx['lang']==='pl'?'Zdjęcie: Polish Abroad':'Photo: Polish Abroad';
    return get_comment_delimited_block_content('core/image',['id'=>$id,'sizeSlug'=>'full','linkDestination'=>'none','className'=>$classes],
        '<figure class="wp-block-image size-full '.esc_attr($classes).'"><img src="'.esc_url($url).'" alt="'.esc_attr($alt).'" class="wp-image-'.$id.'"/><figcaption class="wp-element-caption">'.esc_html($cap).'</figcaption></figure>');
}
function pa_inner(array $ctx,string $label,string $title,string $intro,string $image,array $actions=[]): string {
    // Full-width page hero: the photograph fills the band and the text sits over it (swap the image in the editor).
    $crumb=ecs_youth_group(pa_link($ctx,'home',$ctx['lang']==='pl'?'Strona główna':'Home'),'ec-breadcrumb pa-head-crumb');
    $copy=ecs_youth_group($crumb.ecs_youth_text($label,'ec-kicker').ecs_youth_heading($title,1).ecs_youth_text($intro,'ec-lede').pa_actions($ctx,$actions),'ec-inner-copy');
    return ecs_youth_group(($image?pa_img($ctx,$image,'pa-head-media'):'').ecs_youth_group($copy,'ec-wrap ec-inner-grid'),'ec-inner-hero pa-head','section');
}
function pa_cta(array $ctx,array $title,array $copy,string $key,array $label): string {
    $l=$ctx['lang'];
    return ecs_youth_group(ecs_youth_group(ecs_youth_group(ecs_youth_text(pa_t(['Your next step','Następny krok'],$l),'ec-kicker').ecs_youth_heading(pa_t($title,$l)).ecs_youth_text(pa_t($copy,$l)),'ec-cta-copy').pa_actions($ctx,[$key=>pa_t($label,$l)]),'ec-wrap ec-cta-grid'),'ec-mini-cta ec-open-room','section');
}
function pa_panels(array $ctx,array $rows,string $class=''): string {
    $l=$ctx['lang']; $out=[];
    foreach ($rows as $r) { $out[]=[pa_t($r[0],$l),pa_t($r[1],$l),pa_t($r[2],$l),$r[3]??'',isset($r[4])?pa_t($r[4],$l):'']; }
    return ecs_youth_panels($ctx['urls'],$out,$class);
}
function pa_faqs(array $ctx,array $rows): string { $o=''; foreach ($rows as $r) { $o.=ecs_youth_faq(pa_t($r[0],$ctx['lang']),pa_t($r[1],$ctx['lang'])); } return $o; }
function pa_note(array $ctx,array $text): string { return ecs_youth_text(pa_t($text,$ctx['lang']),'ec-status'); }
function pa_icon(string $key): string { return get_comment_delimited_block_content('elcomware/icon',['key'=>'illustration.'.$key,'decorative'=>true,'size'=>26],''); }

/** Native post list, scoped to one category (and so one language). */
function pa_posts(array $ctx,string $kind,int $limit=6): string {
    // One feed for News, Events, Past events and the home page: the same compact card everywhere (pa-feed).
    $l=$ctx['lang']; $ids=$kind==='latest'?[(int)$ctx['terms']['news'],(int)$ctx['terms']['events']]:[(int)$ctx['terms'][$kind]];
    $event=in_array($kind,['events','past'],true);
    $query=['perPage'=>$limit,'pages'=>0,'offset'=>0,'postType'=>'post','order'=>'desc','orderBy'=>'date','inherit'=>false,'sticky'=>'','taxQuery'=>['category'=>$ids]];
    $card=get_comment_delimited_block_content('core/post-featured-image',['isLink'=>true,'aspectRatio'=>'3/2','className'=>'pa-feed-media'],'')
        .ecs_youth_group(get_comment_delimited_block_content('core/post-date',['format'=>$l==='pl'?'d.m.Y':'j F Y','className'=>'pa-feed-date'.($event?' pa-feed-date--event':'')],'')
        .get_comment_delimited_block_content('core/post-title',['level'=>3,'isLink'=>true,'className'=>'pa-feed-title'],'')
        .get_comment_delimited_block_content('core/post-excerpt',['moreText'=>'','excerptLength'=>20,'className'=>'pa-feed-excerpt'],''),'pa-feed-body');
    $template=get_comment_delimited_block_content('core/post-template',['className'=>'pa-feed-grid','layout'=>['type'=>'default']],$card);
    $empty=get_comment_delimited_block_content('core/query-no-results',[],pa_notice(pa_t($kind==='past'?['No past events yet.','Brak minionych wydarzeń.']:($kind==='events'?['No upcoming events are published yet. Check back soon or follow us on Facebook.','Nie ma jeszcze zaplanowanych wydarzeń. Zajrzyj wkrótce lub obserwuj nas na Facebooku.']:['No news yet.','Brak aktualności.']),$l)));
    $class='pa-feed pa-feed--'.$kind;
    return get_comment_delimited_block_content('core/query',['queryId'=>['events'=>32,'latest'=>33,'past'=>34][$kind]??31,'query'=>$query,'className'=>$class],'<div class="wp-block-query '.$class.'">'.$template.$empty.'</div>');
}
/** Policy documents shown through Site Features Publications. Placeholders until Polish Abroad uploads the real PDFs. */
function pa_policy_docs(): array {
    return [
        'safeguarding'=>[['Safeguarding children and young people policy','Polityka ochrony dzieci i młodzieży'],['How we keep children and young people safe at the Saturday School and at events.','Jak dbamy o bezpieczeństwo dzieci i młodzieży w szkole sobotniej i podczas wydarzeń.']],
        'adults'=>[['Safeguarding adults at risk policy','Polityka ochrony dorosłych w grupie ryzyka'],['How we respond to concerns about adults who take part in our activities.','Jak reagujemy na obawy dotyczące dorosłych uczestniczących w naszych działaniach.']],
        'conduct'=>[['Volunteer code of conduct','Kodeks postępowania wolontariusza'],['What we expect of everyone who volunteers with Polish Abroad.','Czego oczekujemy od wszystkich wolontariuszy Polish Abroad.']],
        'data'=>[['Data protection policy','Polityka ochrony danych'],['How we collect, store and protect personal information.','Jak zbieramy, przechowujemy i chronimy dane osobowe.']],
        'complaints'=>[['Complaints procedure','Procedura składania skarg'],['How to raise a concern or complaint and what happens next.','Jak zgłosić uwagę lub skargę i co dzieje się dalej.']],
        'health'=>[['Health and safety policy','Polityka BHP'],['How we keep our venues and activities safe.','Jak dbamy o bezpieczeństwo miejsc i zajęć.']],
    ];
}

/** Saturday School facts as an editable table. DEMO values until Polish Abroad confirms them. */
function pa_school_facts(array $ctx): string {
    $l=$ctx['lang']; $rows=[
        [['When','Kiedy'],['Saturdays in term time, 10:00 – 13:00','Soboty w czasie roku szkolnego, 10:00 – 13:00']],
        [['Where','Gdzie'],['Holywell DiverseCity, 10–14 Bishop Street, Derry/Londonderry BT48 6PW','Holywell DiverseCity, 10–14 Bishop Street, Derry/Londonderry BT48 6PW']],
        [['Age groups','Grupy wiekowe'],['Ages 4 to 16, in small groups by age and level','Od 4 do 16 lat, w małych grupach według wieku i poziomu']],
        [['Fee','Opłata'],['£60 per term per child, with help available for families who need it','60 £ za semestr za dziecko, z możliwością wsparcia dla rodzin w potrzebie']],
        [['To join','Zapisy'],['Email info@polishabroad.co.uk or use the contact form','Napisz na info@polishabroad.co.uk lub użyj formularza kontaktowego']],
    ];
    $body='';
    foreach ($rows as $r) { $body.='<tr><th scope="row">'.esc_html(pa_t($r[0],$l)).'</th><td>'.esc_html(pa_t($r[1],$l)).'</td></tr>'; }
    return get_comment_delimited_block_content('core/table',['className'=>'pa-dates pa-glance','hasFixedLayout'=>false],
        '<figure class="wp-block-table pa-dates pa-glance"><table><tbody>'.$body.'</tbody></table></figure>')
        .pa_note($ctx,['Demo values for review. Polish Abroad will confirm times, venue, age groups and fees before launch.','Przykładowe dane do przeglądu. Polish Abroad potwierdzi godziny, miejsce, grupy wiekowe i opłaty przed uruchomieniem strony.']);
}

/** Reports and guides shown through Publications on the About page. Placeholders until Polish Abroad supplies the documents. */
function pa_report_docs(): array {
    return [
        'annual-report'=>[['Annual report and accounts','Sprawozdanie roczne i finansowe'],['Our yearly report to the Charity Commission for Northern Ireland, with the year’s accounts.','Coroczne sprawozdanie dla Komisji ds. Organizacji Charytatywnych Irlandii Północnej wraz z rozliczeniem finansowym.']],
        'project-summary'=>[['Stronger for Tomorrow: project summary','Stronger for Tomorrow: podsumowanie projektu'],['What the capacity-building project set out to do and what it has achieved so far.','Cele projektu rozwoju organizacji i jego dotychczasowe rezultaty.']],
        'parent-guide'=>[['Saturday School guide for families','Przewodnik szkoły sobotniej dla rodzin'],['Practical information for new families: classes, drop-off and pick-up, and who to contact.','Praktyczne informacje dla nowych rodzin: zajęcia, przyprowadzanie i odbieranie dzieci oraz kontakty.']],
    ];
}
/** Short history of Polish Abroad, from dated public sources. */
function pa_history(array $ctx): string {
    $l=$ctx['lang']; $rows=[
        ['2008',['Polish Abroad is founded in Derry/Londonderry by volunteers.','Wolontariusze zakładają Polish Abroad w Derry/Londonderry.']],
        ['2013',['Saturday School trips and joint events with Polish Anglers NI.','Wycieczki szkoły sobotniej i wspólne wydarzenia z Polish Anglers NI.']],
        ['2015',['A new home at Holywell DiverseCity, Bishop Street, and a website for the Saturday School.','Nowa siedziba w Holywell DiverseCity przy Bishop Street i strona szkoły sobotniej.']],
        ['2016',['An educational trip to Lublin and Kraków for Saturday School pupils.','Wycieczka edukacyjna uczniów szkoły sobotniej do Lublina i Krakowa.']],
        ['2022',['Polish Independence Day celebrations and a reading break at the school.','Obchody Święta Niepodległości i przerwa na czytanie w szkole.']],
        ['2026',['Stronger for Tomorrow, supported by Dormant Assets NI, strengthens how we work.','Projekt Stronger for Tomorrow, wspierany przez Dormant Assets NI, wzmacnia naszą organizację.']],
    ];
    $body='';
    foreach ($rows as $r) { $body.='<tr><th scope="row">'.esc_html($r[0]).'</th><td>'.esc_html(pa_t($r[1],$l)).'</td></tr>'; }
    return get_comment_delimited_block_content('core/table',['className'=>'pa-dates pa-glance pa-history','hasFixedLayout'=>false],
        '<figure class="wp-block-table pa-dates pa-glance pa-history"><table><tbody>'.$body.'</tbody></table></figure>');
}

/** Saturday School key dates as an editable table. DEMO dates until Polish Abroad confirms them. */
function pa_dates(array $ctx): string {
    $l=$ctx['lang']; $rows=[
        ['2027-01-09',['Sat 9 January 2027','sob. 9 stycznia 2027'],['Spring term starts','Początek semestru wiosennego']],
        ['2027-02-13',['Sat 13 February 2027','sob. 13 lutego 2027'],['Half-term: no school','Ferie: brak zajęć']],
        ['2027-03-27',['27 March – 10 April 2027','27 marca – 10 kwietnia 2027'],['Easter break','Przerwa wielkanocna']],
        ['2027-05-01',['Sat 1 May 2027','sob. 1 maja 2027'],['Constitution Day assembly','Akademia z okazji Święta Konstytucji 3 Maja']],
        ['2027-06-19',['Sat 19 June 2027','sob. 19 czerwca 2027'],['End-of-year celebration and certificates','Zakończenie roku i świadectwa']],
    ];
    $body='';
    foreach ($rows as $r) { $body.='<tr><td><time datetime="'.$r[0].'">'.esc_html(pa_t($r[1],$l)).'</time></td><td>'.esc_html(pa_t($r[2],$l)).'</td></tr>'; }
    $head='<thead><tr><th scope="col">'.esc_html(pa_t(['Date','Data'],$l)).'</th><th scope="col">'.esc_html(pa_t(['What happens','Co się dzieje'],$l)).'</th></tr></thead>';
    return get_comment_delimited_block_content('core/table',['className'=>'pa-dates','hasFixedLayout'=>false],
        '<figure class="wp-block-table pa-dates"><table>'.$head.'<tbody>'.$body.'</tbody></table></figure>')
        .pa_note($ctx,['Demo dates for review. Polish Abroad will confirm the real term dates before launch.','Przykładowe daty do przeglądu. Polish Abroad potwierdzi prawdziwe terminy przed uruchomieniem strony.']);
}
/** Child pages of "Our work" as Harbour programme cards. */
function pa_work(array $ctx,int $limit=4): string {
    $html=ecs_youth_query(['ids'=>['programmes'=>$ctx['ids']['work']]],'programmes',$limit);
    // Harbour's card labels are English; give Polish visitors Polish ones.
    return $ctx['lang']==='pl'?str_replace(['"content":"Explore this programme"','No published programme details yet. Add an item in WordPress when it is ready.'],
        ['"content":"Zobacz więcej"','Brak opublikowanych działań.'],$html):$html;
}

/** Give a section a stable anchor (used by the menus), e.g. /saturday-school/#parents. */
function pa_anchor(string $id,string $html): string {
    $html=preg_replace('/<!-- wp:group \{/','<!-- wp:group {"anchor":"'.$id.'",',$html,1);
    return preg_replace('/<(section|div) class="wp-block-group/','<$1 id="'.$id.'" class="wp-block-group',$html,1);
}
function pa_wrap(string $key,string $body): string { return ecs_youth_group($body,'ec-preset ec-preset--youth ec-page-'.$key); }

/** Page bodies: one function per page key (pa_page_{key}). A new page needs a pa_content() entry and one function here. */
function pa_render_page(string $key,array $page,array $ctx): string {
    $render='pa_page_'.$key;
    return function_exists($render)?$render($page,$ctx):'';
}

function pa_page_home(array $page,array $ctx): string {
    $l=$ctx['lang']; $t=static fn(array $pair)=>pa_t($pair,$l);
    // Harbour's full-screen campaign hero: image slides with one editable message (Studio's Inspector can switch it to video).
    $slides='';
    $scenes=[];
    // Scene photographs that show what Polish Abroad does, each with a short scene caption (edit both in the editor).
    foreach ([['gallery/independence-day-2022-5',['Heritage','Dziedzictwo'],['Independence Day on the school stage','Święto Niepodległości na szkolnej scenie']],
              ['school',['Saturday School','Szkoła sobotnia'],['Story time in Polish','Czytanie po polsku']],
              ['gallery/independence-day-2022-3',['Tradition','Tradycja'],['Folk costume for the celebration','Stroje ludowe na uroczystość']],
              ['gallery/reading-break-2022-5',['Learning together','Wspólna nauka'],['Chess at the reading break','Szachy podczas przerwy na czytanie']],
              ['arch/workshop-council',['Workshops','Warsztaty'],['Making things together','Wspólne tworzenie']],
              ['hero-1',['Community','Społeczność'],['Families and volunteers, together','Rodziny i wolontariusze razem']]] as [$k,$tag,$line]) {
        if (empty($ctx['media'][$k])) { continue; }
        $scenes[]=[$k,$tag,$line];
    }
    // Each slide carries a quiet line indicator (— — —) with its own dash lit; screen readers use the slideshow's own counter.
    foreach ($scenes as $i=>[$k,$tag,$line]) {
        $dash=''; foreach ($scenes as $j=>$_) { $dash.='<span'.($j===$i?' class="is-on"':'').'></span>'; }
        $slides.=ecs_youth_group(pa_img($ctx,$k,'ec-hero-media').ecs_youth_group(ecs_youth_text($t($tag),'pa-scene-tag').ecs_youth_text($t($line),'pa-scene-line'),'pa-scene')
            .get_comment_delimited_block_content('core/html',[],'<div class="pa-dashes" aria-hidden="true">'.$dash.'</div>'),'ec-hero-slide');
    }
    $title=get_comment_delimited_block_content('core/heading',['level'=>1,'className'=>'ec-campaign-title'],'<h1 class="wp-block-heading ec-campaign-title">'.$t(['A community <em>to grow with.</em>','Rośnij <em>razem z nami.</em>']).'</h1>');
    // Hero film (optional): when media/hero/hero-loop.mp4 exists the hero runs in video mode; the first photograph is its poster.
    // Admins can switch between photographs and film in the block's Inspector (Hero media), and replace the film in the Video block.
    $film='';
    $vid=static fn(string $k)=>!empty($ctx['media'][$k])?(string)wp_get_attachment_url((int)$ctx['media'][$k]):'';
    $src=$vid('hero-video'); $mobile=$vid('hero-video-mobile'); $poster=$vid('hero-poster')?:$vid('hero-1');
    if ($src!=='' && $poster!=='') {
        // Phones get the portrait cut (4:5), wider screens the landscape cut. Silent, looping, with a Pause button (theme script).
        $film=get_comment_delimited_block_content('core/html',[],'<figure class="wp-block-video ec-hero-film"><video loop muted playsinline preload="metadata" poster="'.esc_url($poster).'" aria-label="'.esc_attr($t(['Saturday School story: photographs of pupils reading, playing chess, making decorations and performing.','Historia szkoły sobotniej: zdjęcia uczniów czytających, grających w szachy, robiących ozdoby i występujących.'])).'">'
            .($mobile!==''?'<source media="(max-width: 700px)" src="'.esc_url($mobile).'" type="video/mp4">':'')
            .'<source src="'.esc_url($src).'" type="video/mp4"></video></figure>');
    }
    $mode=(PA_HERO_MODE==='images' || $film==='')?'images':'video';
    $hero=ecs_youth_group(ecs_youth_group(ecs_youth_group($slides,'ec-hero-track'),'ec-hero-images','div',['metadata'=>['name'=>'Hero photographs']])
        .ecs_youth_group($film,'ec-hero-video','div',['metadata'=>['name'=>'Hero film (optional)']])
        .ecs_youth_group(ecs_youth_group($title
            .ecs_youth_text($t(['Polish school, support and community in Derry/Londonderry since 2008.','Polska szkoła, wsparcie i społeczność w Derry/Londonderry od 2008 roku.']),'ec-lede')
            .pa_actions($ctx,['school'=>$t(['Our Saturday School','Nasza szkoła sobotnia']),'work'=>$t(['Discover our work','Poznaj nasze działania'])]),'ec-wrap ec-hero-copy'),'ec-hero-overlay'),
        'ec-hero ec-hero-fullbleed pa-cine pa-cine--'.PA_HERO_STYLE.' ec-hero-mode-'.$mode,'section',['ecHeroMode'=>$mode,'metadata'=>['name'=>'Polish Abroad hero — images or video']]);
    $paths=ecs_youth_group(ecs_youth_text($t(['Find your starting point','Od czego zacząć']),'ec-kicker').ecs_youth_heading($t(['Start here.','Zacznij tutaj.'])),'ec-path ec-path-title');
    foreach ([['school',['Families and learners','Rodziny i uczniowie'],['Learn Polish at Saturday School','Nauka w szkole sobotniej'],'school'],
              ['support',['Information and support','Informacja i wsparcie'],['Find help and information','Znajdź pomoc i informacje'],'support'],
              ['volunteer',['Volunteers and partners','Wolontariusze i partnerzy'],['Give your time and skills','Podziel się czasem i umiejętnościami'],'involved']] as $r) {
        $paths.=ecs_youth_group(ecs_youth_text($t($r[1]),'ec-kicker').ecs_youth_heading($t($r[2]),3).pa_link($ctx,$r[3],$t(['Explore this route','Zobacz więcej'])),'ec-path pa-ico pa-ico--'.$r[0]);
    }
    $body=$hero.ecs_youth_group(ecs_youth_group($paths,'ec-wrap ec-pathways'),'ec-pathways-section','section');
    // A. Who we are: statement, photograph and plain facts.
    $kick=static fn(array $x)=>ecs_youth_text($t($x),'pa-kicker');
    $facts='';
    foreach ([[['2008','2008'],['Serving the community since','Działamy dla społeczności od']],
              [['Saturdays','Soboty'],['Polish school in term time','Polska szkoła w czasie roku szkolnego']],
              [['EN · PL','EN · PL'],['Help in Polish and English','Pomoc po polsku i po angielsku']],
              [['NIC102361','NIC102361'],['Registered charity, run by volunteers','Organizacja charytatywna prowadzona przez wolontariuszy']]] as $f) {
        $facts.=ecs_youth_group(ecs_youth_text($t($f[0]),'pa-fact-value').ecs_youth_text($t($f[1]),'pa-fact-label'),'pa-fact');
    }
    $body.=ecs_youth_group(ecs_youth_group(
        ecs_youth_group($kick(['About Polish Abroad','O Polish Abroad'])
            .ecs_youth_heading($t(['Our roots are Polish. Our welcome is for everyone.','Nasze korzenie są polskie. Zapraszamy wszystkich.']))
            .ecs_youth_text($t(['Polish Abroad is a volunteer-led, non-profit organisation in Derry/Londonderry. Since 2008 we have helped Polish and wider Central and Eastern European families settle, learn and take part in life in Northern Ireland, while keeping their language and culture close.','Polish Abroad to prowadzona przez wolontariuszy organizacja non-profit w Derry/Londonderry. Od 2008 roku pomagamy polskim rodzinom oraz rodzinom z Europy Środkowej i Wschodniej zadomowić się, uczyć i uczestniczyć w życiu Irlandii Północnej, zachowując bliskość z własnym językiem i kulturą.']),'pa-lede')
            .pa_link($ctx,'about',$t(['Read our story','Poznaj naszą historię'])),'pa-intro-copy')
        .pa_img($ctx,'community','pa-intro-photo'),'ec-wrap pa-intro')
        .ecs_youth_group($facts,'ec-wrap pa-facts'),'pa-home-intro','section');
    // B. What we do: four equal, plain cards.
    $cards='';
    foreach ([['school',['Saturday School','Szkoła sobotnia'],['Polish language, culture and friendship for children and young people.','Język polski, kultura i przyjaźnie dla dzieci i młodzieży.'],'school'],
              ['support',['Information and support','Informacja i wsparcie'],['Clear information and signposting about services and rights.','Jasne informacje i wskazówki dotyczące usług i praw.'],'support'],
              ['community',['Community life','Życie społeczności'],['Celebrations, events and volunteering that bring people together.','Święta, wydarzenia i wolontariat, które łączą ludzi.'],'community'],
              ['project',['Stronger for Tomorrow','Stronger for Tomorrow'],['Our project to strengthen skills, leadership and sustainability.','Nasz projekt rozwijający umiejętności, przywództwo i trwałość organizacji.'],'project']] as $c) {
        $cards.=ecs_youth_group(ecs_youth_heading($t($c[1]),3).ecs_youth_text($t($c[2])).pa_link($ctx,$c[3],$t(['Learn more','Dowiedz się więcej'])),'pa-work-card pa-ico pa-ico--'.$c[0]);
    }
    $body.=ecs_youth_group(ecs_youth_group(ecs_youth_group($kick(['What we do','Co robimy']).ecs_youth_heading($t(['Learning, support and community, in one place.','Edukacja, wsparcie i społeczność w jednym miejscu.'])),'pa-section-head')
        .ecs_youth_group($cards,'pa-work-grid'),'ec-wrap'),'pa-home-work','section');
    // C. Saturday School feature.
    $points='';
    foreach ([['Lessons in Polish for different age groups','Lekcje po polsku dla różnych grup wiekowych'],['Culture, traditions and national celebrations','Kultura, tradycje i święta narodowe'],['A safe, friendly place to make friends','Bezpieczne, przyjazne miejsce do nawiązywania przyjaźni']] as $pt) {
        $points.=ecs_youth_text($t($pt),'pa-point');
    }
    $body.=ecs_youth_group(ecs_youth_group(pa_img($ctx,'school','pa-feature-photo')
        .ecs_youth_group($kick(['Saturday School','Szkoła sobotnia'])
            .ecs_youth_heading($t(['Keeping Polish alive, one Saturday at a time.','Pielęgnujemy język polski, sobota po sobocie.']))
            .ecs_youth_text($t(['Our school helps children and young people grow up confident in two languages and proud of where they come from.','Nasza szkoła pomaga dzieciom i młodzieży dorastać pewnie w dwóch językach i z dumą z własnych korzeni.']),'pa-lede')
            .ecs_youth_group($points,'pa-points')
            .pa_actions($ctx,['school'=>$t(['About the school','O szkole']),'contact'=>$t(['Ask about a place','Zapytaj o miejsce'])]),'pa-feature-copy'),'ec-wrap pa-feature'),'pa-home-school','section');
    // D. Latest news and events.
    $body.=ecs_youth_group(ecs_youth_group(ecs_youth_group(ecs_youth_group($kick(['News and events','Aktualności i wydarzenia']).ecs_youth_heading($t(['Latest from our community.','Najnowsze z naszej społeczności.'])),'pa-section-head')
            .ecs_youth_group(pa_link($ctx,'news',$t(['All news','Wszystkie aktualności'])).pa_link($ctx,'events',$t(['All events','Wszystkie wydarzenia'])),'pa-head-links'),'pa-head-row')
        .pa_posts($ctx,'latest',3),'ec-wrap'),'pa-home-news','section');
    // E. Project and funder acknowledgement.
    $body.=ecs_youth_group(ecs_youth_group(
        ecs_youth_group($kick(['Stronger for Tomorrow','Stronger for Tomorrow'])
            .ecs_youth_heading($t(['Building a stronger organisation for the next generation.','Budujemy silniejszą organizację dla kolejnego pokolenia.']))
            .ecs_youth_text($t(['A capacity-building project to strengthen our digital skills, governance, leadership and long-term sustainability.','Projekt rozwojowy wzmacniający nasze umiejętności cyfrowe, zarządzanie, przywództwo i długoterminową stabilność.'])),'pa-project-copy')
        .ecs_youth_group(ecs_youth_text($t(['Supported by','Wspierane przez']),'pa-fund-label').ecs_youth_text('Dormant Assets NI','pa-fund-name').ecs_youth_text('The National Lottery Community Fund','pa-fund-name')
            .pa_link($ctx,'project',$t(['About the project','O projekcie'])),'pa-fund'),'ec-wrap pa-project'),'pa-home-project','section');
    return pa_wrap('home',$body);
}

function pa_page_about(array $page,array $ctx): string {
    $l=$ctx['lang']; $t=static fn(array $pair)=>pa_t($pair,$l);
    return pa_wrap('about',pa_inner($ctx,$t(['About Polish Abroad','O Polish Abroad']),$t(['Our story is a shared one.','Nasza historia jest wspólna.']),
        $t(['Polish Abroad brings people together through language, culture, learning and community life in Derry/Londonderry.','Polish Abroad łączy ludzi poprzez język, kulturę, edukację i życie społeczne w Derry/Londonderry.']),'community',['work'=>$t(['Discover our work','Poznaj nasze działania'])])
        .pa_anchor('mission',ecs_youth_section($t(['01 / Since 2008','01 / Od 2008 roku']),$t(['Rooted in Derry/Londonderry.','Zakorzenieni w Derry/Londonderry.']),
            ecs_youth_text($t(['Established in 2008, Polish Abroad is a volunteer-led, non-profit community organisation supporting the Polish and wider Central and Eastern European community in Northern Ireland.','Polish Abroad, założone w 2008 roku, to organizacja społeczna non-profit prowadzona przez wolontariuszy, wspierająca społeczność polską oraz społeczności Europy Środkowej i Wschodniej w Irlandii Północnej.']),'ec-section-description')
            .pa_panels($ctx,[
                [['Learn','Nauka'],['Language and heritage','Język i dziedzictwo'],['Our Saturday School connects children and young people with Polish language and culture.','Szkoła sobotnia łączy dzieci i młodzież z językiem i kulturą polską.'],'school',['Saturday School','Szkoła sobotnia']],
                [['Support','Wsparcie'],['Information and rights','Informacja i prawa'],['We help families find information, access services and understand their rights.','Pomagamy rodzinom znaleźć informacje, korzystać z usług i poznać swoje prawa.'],'support',['Information and support','Informacja i wsparcie']],
                [['Belong','Wspólnota'],['Participation','Uczestnictwo'],['We support integration, participation and volunteering in local community life.','Wspieramy integrację, uczestnictwo i wolontariat w życiu lokalnej społeczności.'],'community',['Community life','Życie społeczności']]])))
        .pa_anchor('team',ecs_youth_section($t(['02 / Our people','02 / Nasi ludzie']),$t(['Run by volunteers, for the community.','Prowadzone przez wolontariuszy dla społeczności.']),
            ecs_youth_text($t(['Our trustees, teachers and volunteers give their time to keep the school and community activities running.','Nasi członkowie zarządu, nauczyciele i wolontariusze poświęcają swój czas, aby prowadzić szkołę i działania społeczne.']))
            .pa_note($ctx,['Team and volunteer profiles, with consented photographs, will be added by Polish Abroad.','Sylwetki zespołu i wolontariuszy, ze zdjęciami udostępnionymi za zgodą, doda Polish Abroad.']),'ec-sage'))
        .pa_anchor('history',ecs_youth_section($t(['03 / Our story','03 / Nasza historia']),$t(['Milestones since 2008.','Najważniejsze momenty od 2008 roku.']),pa_history($ctx)))
        .pa_anchor('reports',ecs_youth_section($t(['04 / Reports and guides','04 / Raporty i przewodniki']),$t(['Read about our work.','Przeczytaj o naszej pracy.']),
            get_comment_delimited_block_content('elcomware/publications',['limit'=>6,'layout'=>'list','topic'=>$l==='pl'?'raporty':'reports'],'')
            .pa_note($ctx,['Placeholder list for review. Polish Abroad will add each document when it is approved.','Lista przykładowa do przeglądu. Polish Abroad doda każdy dokument po zatwierdzeniu.']),'ec-sage pa-docs'))
        .pa_cta($ctx,['Bring your perspective.','Wnieś swoje doświadczenie.'],['There are many ways to contribute to community life.','Do życia społeczności można włączyć się na wiele sposobów.'],'involved',['Explore volunteering','Poznaj wolontariat']));
}

function pa_page_work(array $page,array $ctx): string {
    $l=$ctx['lang']; $t=static fn(array $pair)=>pa_t($pair,$l);
    return pa_wrap('programmes',pa_inner($ctx,$t(['Activities and projects','Działania i projekty']),$t(['Good things happen when we come together.','Dobre rzeczy dzieją się, gdy działamy razem.']),
        $t(['Explore the work that connects our community with learning, culture, support and opportunity.','Poznaj działania, które łączą naszą społeczność z edukacją, kulturą, wsparciem i nowymi możliwościami.']),'community',['contact'=>$t(['Ask us a question','Zadaj pytanie'])])
        .ecs_youth_section($t(['01 / Our activities','01 / Nasze działania']),$t(['Find your starting point.','Znajdź swój punkt wyjścia.']),pa_work($ctx,8))
        .pa_cta($ctx,['Not sure where to begin?','Nie wiesz, od czego zacząć?'],['Tell us what you are looking for and we will point you in the right direction.','Napisz, czego szukasz, a wskażemy właściwą drogę.'],'contact',['Send us a message','Napisz do nas']));
}

function pa_page_school(array $page,array $ctx): string {
    $l=$ctx['lang']; $t=static fn(array $pair)=>pa_t($pair,$l);
    return pa_wrap('school',pa_signal($ctx,'school',[['Every Saturday in term time','W soboty w czasie roku szkolnego'],['Polish language, culture and heritage','Język polski, kultura i dziedzictwo'],['Ask the school team about places','Zapytaj zespół szkoły o miejsca']])
        .pa_desk($ctx)
        .pa_anchor('at-a-glance',ecs_youth_section($t(['At a glance','W skrócie']),$t(['The school in five lines.','Szkoła w pięciu punktach.']),pa_school_facts($ctx),'pa-glance-section'))
        .pa_anchor('parents',ecs_youth_section($t(['01 / Parents and pupils','01 / Rodzice i uczniowie']),$t(['How the school works.','Jak działa szkoła.']),pa_panels($ctx,[
            [['New families','Nowe rodziny'],['Joining the school','Zapisy do szkoły'],['Ask about classes, age groups, places and how enrolment works. We only need a parent or carer’s contact details to start.','Zapytaj o zajęcia, grupy wiekowe, wolne miejsca i zapisy. Na początek potrzebujemy tylko danych kontaktowych rodzica lub opiekuna.'],'contact',['Ask the school team','Zapytaj zespół szkoły']],
            [['Current families','Obecne rodziny'],['Term dates and updates','Terminy i informacje'],['Find school news, term dates and community events in one place.','Aktualności szkolne, terminy i wydarzenia w jednym miejscu.'],'events',['See events','Zobacz wydarzenia']],
            [['Pupils','Uczniowie'],['Learning together','Wspólna nauka'],['Lessons in Polish, creative projects, celebrations and competitions with friends.','Lekcje po polsku, projekty plastyczne, święta i konkursy razem z przyjaciółmi.'],'news',['Read pupil news','Aktualności uczniów']]],'ec-process-steps'),'ec-process ec-workbench'))
        .pa_anchor('classes',ecs_youth_section($t(['02 / Classes','02 / Zajęcia']),$t(['Before your first Saturday.','Przed pierwszą sobotą.']),pa_faqs($ctx,[
            [['Who can join?','Kto może dołączyć?'],['Children and young people who want to learn or keep up their Polish. Ask the school team about the current age groups.','Dzieci i młodzież, które chcą uczyć się języka polskiego lub go podtrzymywać. O aktualne grupy wiekowe zapytaj zespół szkoły.']],
            [['When and where are classes?','Kiedy i gdzie odbywają się zajęcia?'],['Saturdays in term time, 10:00 to 13:00, at Holywell DiverseCity on Bishop Street (demo details). Term dates are on our events page.','W soboty w czasie roku szkolnego, 10:00–13:00, w Holywell DiverseCity przy Bishop Street (dane przykładowe). Terminy znajdziesz na stronie wydarzeń.']],
            [['Is there a fee?','Czy zajęcia są płatne?'],['£60 per term per child (demo figure). Ask the school team about support if cost is a barrier.','60 £ za semestr za dziecko (kwota przykładowa). Jeśli koszt jest przeszkodą, zapytaj zespół szkoły o wsparcie.']],
            [['How do you keep children safe?','Jak dbacie o bezpieczeństwo dzieci?'],['Our safeguarding policy applies to all school activities. You can read it on our policies page.','Nasza polityka ochrony dzieci obowiązuje podczas wszystkich zajęć. Znajdziesz ją na stronie z zasadami.']]])
            .pa_link($ctx,'policies',$t(['Read our policies','Przeczytaj nasze zasady']))
            ,'ec-sage'))
        .pa_anchor('enrolment',pa_cta($ctx,['Ready to join us on a Saturday?','Chcesz dołączyć do nas w sobotę?'],['Send the school team a short message and we will get back to you.','Wyślij krótką wiadomość do zespołu szkoły, a odezwiemy się.'],'contact',['Message the school','Napisz do szkoły'])));
}

function pa_page_support(array $page,array $ctx): string {
    $l=$ctx['lang']; $t=static fn(array $pair)=>pa_t($pair,$l);
    return pa_wrap('support',pa_signal($ctx,'support',[['Information, signposting and advice','Informacja, wskazówki i porady'],['Services and rights in Northern Ireland','Usługi i prawa w Irlandii Północnej'],['Ask us in Polish or English','Napisz do nas po polsku lub po angielsku']])
        .ecs_youth_section($t(['01 / How we help','01 / Jak pomagamy']),$t(['Start with a conversation.','Zacznij od rozmowy.']),pa_panels($ctx,[
            [['Information','Informacja'],['Clear answers in your language','Jasne odpowiedzi w Twoim języku'],['Questions about local services, schools, health or community life.','Pytania o lokalne usługi, szkoły, zdrowie czy życie społeczności.']],
            [['Signposting','Wskazówki'],['The right organisation for you','Właściwa organizacja dla Ciebie'],['We point you to the service or partner organisation that can help.','Wskażemy usługę lub organizację partnerską, która może pomóc.']],
            [['Rights','Prawa'],['Understand your options','Poznaj swoje możliwości'],['General information to help families understand their rights and next steps.','Ogólne informacje, które pomogą rodzinom poznać swoje prawa i kolejne kroki.']]],'ec-process-steps'),'ec-process')
        .ecs_youth_section($t(['02 / Good to know','02 / Warto wiedzieć']),$t(['Before you get in touch.','Zanim się z nami skontaktujesz.']),pa_faqs($ctx,[
            [['Is this an emergency service?','Czy to pomoc w nagłych wypadkach?'],['No. In an emergency call 999. We are volunteers and cannot respond immediately.','Nie. W nagłych wypadkach dzwoń pod 999. Jesteśmy wolontariuszami i nie możemy odpowiedzieć natychmiast.']],
            [['Is it professional legal advice?','Czy to profesjonalna porada prawna?'],['We give general information and signposting. For legal or financial advice we will point you to a qualified service.','Udzielamy ogólnych informacji i wskazówek. W sprawach prawnych lub finansowych wskażemy wykwalifikowaną instytucję.']]]),'ec-sage')
        .pa_cta($ctx,['Have a question?','Masz pytanie?'],['Write to us in Polish or English.','Napisz do nas po polsku lub po angielsku.'],'contact',['Send us a message','Napisz do nas']));
}

function pa_page_community(array $page,array $ctx): string {
    $l=$ctx['lang']; $t=static fn(array $pair)=>pa_t($pair,$l);
    return pa_wrap('community',pa_signal($ctx,'community',[['Events, celebrations and projects','Wydarzenia, święta i projekty'],['Integration and participation','Integracja i uczestnictwo'],['Everyone is welcome','Wszyscy są mile widziani']])
        .ecs_youth_section($t(['01 / Take part','01 / Weź udział']),$t(['Ways to join in.','Jak się włączyć.']),pa_panels($ctx,[
            [['Events','Wydarzenia'],['Celebrations and meet-ups','Święta i spotkania'],['Polish traditions and community gatherings through the year.','Polskie tradycje i spotkania społeczności przez cały rok.'],'events',['See events','Zobacz wydarzenia']],
            [['Volunteering','Wolontariat'],['Share a skill','Podziel się umiejętnościami'],['Help at events, at the school or behind the scenes.','Pomagaj przy wydarzeniach, w szkole lub za kulisami.'],'involved',['Volunteer with us','Zostań wolontariuszem']],
            [['Partnerships','Partnerstwa'],['Work with us','Współpracuj z nami'],['Local organisations can partner with us on inclusion and community projects.','Lokalne organizacje mogą współpracować z nami przy projektach integracyjnych.'],'contact',['Talk to us','Porozmawiaj z nami']]],'ec-process-steps'),'ec-process ec-workbench')
        .ecs_youth_section($t(['02 / Recent highlights','02 / Ostatnie wydarzenia']),$t(['What we have done together.','Co zrobiliśmy razem.']),pa_posts($ctx,'past',3)
            .pa_link($ctx,'events',$t(['See all events','Zobacz wszystkie wydarzenia'])),'ec-stories pa-past')
        .pa_cta($ctx,['Want to help?','Chcesz pomóc?'],['Tell us what you enjoy doing.','Powiedz nam, co lubisz robić.'],'involved',['Take part','Działaj z nami']));
}

function pa_page_project(array $page,array $ctx): string {
    $l=$ctx['lang']; $t=static fn(array $pair)=>pa_t($pair,$l);
    return pa_wrap('project',pa_signal($ctx,'project',[['Capacity-building project','Projekt rozwoju organizacji'],['Digital capacity, governance, leadership','Kompetencje cyfrowe, zarządzanie, przywództwo'],['Dormant Assets NI · The National Lottery Community Fund','Dormant Assets NI · The National Lottery Community Fund']])
        .ecs_youth_section($t(['01 / The project','01 / Projekt']),$t(['What the project will change.','Co zmieni projekt.']),pa_panels($ctx,[
            [['Digital','Cyfrowo'],['A website volunteers can run','Strona prowadzona przez wolontariuszy'],['A bilingual website and simple tools so volunteers can share news and events.','Dwujęzyczna strona i proste narzędzia do publikowania aktualności i wydarzeń.']],
            [['Governance','Zarządzanie'],['Clear ways of working','Jasne zasady działania'],['Stronger policies, roles and decision-making.','Lepsze zasady, role i sposób podejmowania decyzji.']],
            [['Leadership','Przywództwo'],['A sustainable future','Stabilna przyszłość'],['Supporting volunteers and leaders to keep the organisation strong.','Wsparcie wolontariuszy i liderów, aby organizacja była silna.']]],'ec-process-steps'),'ec-process')
        .ecs_youth_section($t(['02 / Funding','02 / Finansowanie']),$t(['Supported by Dormant Assets NI.','Wspierany przez Dormant Assets NI.']),
            ecs_youth_text($t(['Stronger for Tomorrow is supported through Dormant Assets NI funding delivered by The National Lottery Community Fund.','Projekt Stronger for Tomorrow jest wspierany ze środków Dormant Assets NI, przekazywanych przez The National Lottery Community Fund.']))
            .pa_note($ctx,['Funder logos and acknowledgement wording to follow the funder’s guidance.','Logotypy i formuła podziękowania zgodnie z wytycznymi grantodawcy.']),'ec-sage'));
}

function pa_page_news(array $page,array $ctx): string {
    $l=$ctx['lang']; $t=static fn(array $pair)=>pa_t($pair,$l);
    return pa_wrap('news',pa_inner($ctx,$t(['From our community','Z życia społeczności']),$t(['News','Aktualności']),$t(['Stories, updates and shared moments, in English and Polish.','Historie, informacje i wspólne chwile po polsku i po angielsku.']),'hero-2')
        .ecs_youth_section($t(['Latest','Najnowsze']),$t(['Stories from our community.','Historie naszej społeczności.']),pa_posts($ctx,'news',12),'ec-stories')
        .pa_cta($ctx,['Don’t miss an event.','Nie przegap wydarzenia.'],['See what is coming up.','Zobacz, co przed nami.'],'events',['See events','Zobacz wydarzenia']));
}

function pa_page_gallery(array $page,array $ctx): string {
    $l=$ctx['lang']; $t=static fn(array $pair)=>pa_t($pair,$l);
    $albums='';
    foreach (pa_gallery_albums() as $slug=>$al) {
        $imgs='';
        for ($i=1;$i<=$al['count'];$i++) {
            $id=(int)($ctx['media']['gallery/'.$slug.'-'.$i]??0); $url=$id?wp_get_attachment_url($id):''; if (!$url) { continue; }
            $alt=get_post_meta($id,'_wp_attachment_image_alt',true);
            $imgs.=get_comment_delimited_block_content('core/image',['id'=>$id,'sizeSlug'=>'large','linkDestination'=>'none','lightbox'=>['enabled'=>true]],
                '<figure class="wp-block-image size-large"><img src="'.esc_url($url).'" alt="'.esc_attr($alt).'" class="wp-image-'.$id.'"/></figure>');
        }
        if ($imgs==='') { continue; }
        $grid=get_comment_delimited_block_content('core/gallery',['columns'=>4,'linkTo'=>'none','sizeSlug'=>'large','imageCrop'=>true,'className'=>'pa-album-grid'],
            '<figure class="wp-block-gallery has-nested-images columns-4 is-cropped pa-album-grid">'.$imgs.'</figure>');
        $albums.=ecs_youth_group(ecs_youth_group(ecs_youth_text($t($al['when']),'pa-kicker').ecs_youth_heading($t($al['title'])).ecs_youth_text(sprintf($t(['%d photographs','Zdjęcia: %d']),$al['count']),'pa-album-count'),'pa-album-head').$grid,'ec-wrap pa-album','section');
    }
    return pa_wrap('gallery',pa_inner($ctx,$t(['Moments we share','Wspólne chwile']),$t(['Gallery','Galeria']),$t(['Photographs from Saturday School and community events. Select a photo to enlarge it, then move through the album with the arrow buttons or your keyboard’s arrow keys. Press Escape to close.','Zdjęcia ze szkoły sobotniej i wydarzeń społeczności. Wybierz zdjęcie, aby je powiększyć, a potem przeglądaj album strzałkami na ekranie lub klawiszami strzałek. Naciśnij Escape, aby zamknąć.']),'hero-3')
        .ecs_youth_group($albums,'pa-gallery')
        .pa_note($ctx,['Photographs are shared with the permission of the families shown. To ask for a photo to be removed, contact us.','Zdjęcia publikujemy za zgodą widocznych na nich rodzin. Aby poprosić o usunięcie zdjęcia, napisz do nas.'])
        .pa_cta($ctx,['Have photos from an event?','Masz zdjęcia z wydarzenia?'],['Send them to us and we will add them with your permission.','Prześlij je nam, a dodamy je za Twoją zgodą.'],'contact',['Send us a message','Napisz do nas']));
}

function pa_page_events(array $page,array $ctx): string {
    $l=$ctx['lang']; $t=static fn(array $pair)=>pa_t($pair,$l);
    return pa_wrap('events',pa_inner($ctx,$t(['Come together','Spotkajmy się']),$t(['Events','Wydarzenia']),$t(['Community events, celebrations and school dates, and how to take part.','Wydarzenia, święta i terminy szkolne oraz jak wziąć w nich udział.']),'arch/end-of-year-2016')
        .pa_anchor('upcoming',ecs_youth_section($t(['01 / Coming up','01 / Nadchodzące']),$t(['Be part of it.','Bądź częścią wspólnoty.']),pa_posts($ctx,'events',6),'ec-stories'))
        .pa_anchor('term-dates',ecs_youth_section($t(['02 / School calendar','02 / Kalendarz szkolny']),$t(['Saturday School dates, 2026–27.','Terminy szkoły sobotniej 2026–27.']),pa_dates($ctx),'ec-sage'))
        .pa_anchor('past-events',ecs_youth_section($t(['03 / Past events','03 / Minione wydarzenia']),$t(['What we have shared.','Co już za nami.']),pa_posts($ctx,'past',6)
            .pa_link($ctx,'gallery',$t(['See photographs in the gallery','Zobacz zdjęcia w galerii'])),'ec-stories pa-past'))
        .pa_cta($ctx,['Organising something together?','Chcesz coś zorganizować razem z nami?'],['Partners and volunteers are always welcome.','Partnerzy i wolontariusze są zawsze mile widziani.'],'involved',['Take part','Działaj z nami']));
}

function pa_page_involved(array $page,array $ctx): string {
    $l=$ctx['lang']; $t=static fn(array $pair)=>pa_t($pair,$l);
    return pa_wrap('involved',pa_inner($ctx,$t(['Take part','Działaj z nami']),$t(['Your time can make a difference.','Twój czas może wiele zmienić.']),
            $t(['Share your experience, develop a skill and help strengthen community life.','Podziel się doświadczeniem, rozwijaj umiejętności i pomagaj wzmacniać życie społeczności.']),'community',['contact'=>$t(['Ask about volunteering','Zapytaj o wolontariat'])])
        .ecs_youth_section($t(['01 / Ways to help','01 / Jak pomóc']),$t(['Choose what works for you.','Wybierz, co Ci odpowiada.']),pa_panels($ctx,[
            [['Volunteer','Wolontariat'],['Share your time','Podziel się czasem'],['Help at the Saturday School, at events or with communications and admin.','Pomagaj w szkole sobotniej, przy wydarzeniach lub w komunikacji i administracji.'],'volunteer',['Ask about volunteering','Zapytaj o wolontariat']],
            [['Partner','Partnerstwo'],['Work with us','Współpracuj z nami'],['Organisations that share our commitment to learning and inclusion are welcome.','Zapraszamy organizacje, którym bliskie są edukacja i integracja.'],'contact',['Start a conversation','Porozmawiajmy']],
            [['Support','Wsparcie'],['Help our work grow','Pomóż nam się rozwijać'],['Find out how you can support Polish Abroad.','Dowiedz się, jak wesprzeć Polish Abroad.'],'give',['Ways to support','Jak wesprzeć']]]))
        .ecs_youth_section($t(['02 / Volunteering','02 / Wolontariat']),$t(['Start with a conversation.','Zacznij od rozmowy.']),pa_faqs($ctx,[
            [['Do I need experience?','Czy potrzebuję doświadczenia?'],['No. Tell us what you enjoy and we will explain current opportunities and any training or checks a role needs.','Nie. Powiedz nam, co lubisz robić, a wyjaśnimy aktualne możliwości oraz wymagane szkolenia lub sprawdzenia.']],
            [['Can I help just once?','Czy mogę pomóc jednorazowo?'],['Yes. Some events need extra hands for a day. Other roles, such as at the school, need regular time.','Tak. Niektóre wydarzenia potrzebują pomocy na jeden dzień. Inne role, np. w szkole, wymagają regularności.']]]),'ec-sage')
        .pa_cta($ctx,['Ready to talk?','Chcesz porozmawiać?'],['Send us a short message about how you would like to help.','Napisz krótko, jak chcesz pomóc.'],'contact',['Send us a message','Napisz do nas']));
}

function pa_page_give(array $page,array $ctx): string {
    $l=$ctx['lang']; $t=static fn(array $pair)=>pa_t($pair,$l);
    return pa_wrap('give',pa_inner($ctx,$t(['Support Polish Abroad','Wesprzyj Polish Abroad']),$t(['Help our community grow.','Pomóż naszej społeczności się rozwijać.']),
            $t(['Your support helps us run the Saturday School, community events and information for families.','Twoje wsparcie pomaga nam prowadzić szkołę sobotnią, wydarzenia i informacje dla rodzin.']),'')
        .ecs_youth_section($t(['01 / Ways to support','01 / Jak wesprzeć']),$t(['Giving is not the only way.','Nie tylko darowizny.']),pa_panels($ctx,[
            [['Time','Czas'],['Volunteer','Wolontariat'],['Share a skill at the school or at events.','Podziel się umiejętnościami w szkole lub przy wydarzeniach.'],'involved',['Take part','Działaj z nami']],
            [['Partnership','Partnerstwo'],['Work with us','Współpracuj z nami'],['Partner on a project or event.','Współpracuj przy projekcie lub wydarzeniu.'],'contact',['Send us a message','Napisz do nas']],
            [['Donations','Darowizny'],['Give to our work','Wesprzyj finansowo'],['Ask us how to make a donation.','Zapytaj nas, jak przekazać darowiznę.'],'contact',['Ask about donating','Zapytaj o darowiznę']]]))
        .pa_note($ctx,['Demo: donations by bank transfer, with details sent on request from info@polishabroad.co.uk. Polish Abroad will confirm its giving method, and whether to add an online donation button, before launch.','Przykład: darowizny przelewem, dane wysyłamy na prośbę z adresu info@polishabroad.co.uk. Polish Abroad potwierdzi formę wsparcia i ewentualny przycisk darowizn online przed uruchomieniem strony.']));
}

function pa_page_contact(array $page,array $ctx): string {
    $l=$ctx['lang']; $t=static fn(array $pair)=>pa_t($pair,$l);
    return pa_wrap('contact',pa_inner($ctx,$t(['Enquiries','Zapytania']),$t(['Let’s start a conversation.','Zacznijmy rozmowę.']),$t(['Questions about the school, community activities or volunteering? Get in touch with Polish Abroad in Polish or English.','Masz pytania o szkołę, działania społeczne lub wolontariat? Napisz do Polish Abroad po polsku lub po angielsku.']),'community')
        .ecs_youth_section($t(['01 / Reach the team','01 / Zespół']),$t(['How to reach us.','Jak się z nami skontaktować.']),pa_panels($ctx,[
            [['Email','E-mail'],['info@polishabroad.co.uk','info@polishabroad.co.uk'],['We aim to reply within a few working days.','Staramy się odpowiadać w ciągu kilku dni roboczych.']],
            [['Where we are','Gdzie jesteśmy'],['Derry/Londonderry','Derry/Londonderry'],['Northern Ireland','Irlandia Północna']],
            [['Social media','Media społecznościowe'],['Facebook','Facebook'],['Follow Polish Abroad for news, photos and events.','Obserwuj Polish Abroad, aby być na bieżąco.']]])
            .get_comment_delimited_block_content('core/paragraph',['className'=>'ec-textlink'],'<p class="ec-textlink"><a href="mailto:info@polishabroad.co.uk">'.$t(['Email info@polishabroad.co.uk','Napisz na info@polishabroad.co.uk']).'</a></p>')
            .get_comment_delimited_block_content('core/paragraph',['className'=>'ec-textlink'],'<p class="ec-textlink"><a href="https://www.facebook.com/polishabroadNI/">'.$t(['Polish Abroad on Facebook','Polish Abroad na Facebooku']).'</a></p>'))
        .ecs_youth_section($t(['02 / Send a message','02 / Wyślij wiadomość']),$t(['Write to us here.','Napisz do nas tutaj.']),
            pa_form($ctx,['Write to us by email and we will reply within a few working days, in Polish or English.','Napisz do nas e-mail, a odpowiemy w ciągu kilku dni roboczych, po polsku lub po angielsku.'])
            .pa_link($ctx,'volunteer',$t(['Want to volunteer? Use the volunteer form','Chcesz zostać wolontariuszem? Wypełnij formularz'])),'ec-sage'));
}

function pa_page_volunteer(array $page,array $ctx): string {
    $l=$ctx['lang']; $t=static fn(array $pair)=>pa_t($pair,$l);
    return pa_wrap('volunteer',pa_inner($ctx,$t(['Take part','Działaj z nami']),$t(['Volunteer with Polish Abroad.','Zostań wolontariuszem Polish Abroad.']),$t(['Tell us a little about yourself, what you enjoy doing and when you are free. We will get back to you about current opportunities.','Napisz kilka słów o sobie, co lubisz robić i kiedy masz czas. Odezwiemy się z informacją o aktualnych możliwościach.']),'arch/workshop-council')
        .ecs_youth_section($t(['Volunteer enquiry','Zgłoszenie']),$t(['Start the conversation.','Zacznijmy rozmowę.']),
            pa_form($ctx,['Tell us a little about yourself and how you would like to help, and we will be in touch.','Napisz kilka słów o sobie i o tym, jak chcesz pomóc, a odezwiemy się.'])
            .pa_note($ctx,['Please don’t include sensitive details. Any checks a role needs are arranged separately.','Nie podawaj danych wrażliwych. Ewentualne sprawdzenia wymagane do danej roli ustalamy osobno.']),'ec-sage'));
}

function pa_page_policies(array $page,array $ctx): string {
    $l=$ctx['lang']; $t=static fn(array $pair)=>pa_t($pair,$l);
    return pa_wrap('policies',pa_inner($ctx,$t(['Policies','Zasady']),$t(['Policies and safeguarding','Zasady i ochrona dzieci']),$t(['How we keep children, young people and volunteers safe, and how we run the organisation.','Jak dbamy o bezpieczeństwo dzieci, młodzieży i wolontariuszy oraz jak działa nasza organizacja.']),'school')
        .ecs_youth_section($t(['01 / Safeguarding','01 / Ochrona dzieci']),$t(['Everyone’s responsibility.','Odpowiedzialność nas wszystkich.']),
            ecs_youth_text($t(['Polish Abroad is committed to safeguarding the children, young people and adults who take part in our activities. If you have a concern, please speak to a member of the team. If someone is in immediate danger, call 999.','Polish Abroad dba o bezpieczeństwo dzieci, młodzieży i dorosłych uczestniczących w naszych działaniach. Jeśli masz wątpliwości, porozmawiaj z członkiem zespołu. Jeśli komuś grozi bezpośrednie niebezpieczeństwo, dzwoń pod 999.'])))
        .ecs_youth_section($t(['02 / Documents','02 / Dokumenty']),$t(['Our policies and procedures.','Nasze zasady i procedury.']),
            get_comment_delimited_block_content('elcomware/publications',['limit'=>12,'layout'=>'list','topic'=>$l==='pl'?'zasady-dokumenty':'policies'],'')
            .pa_note($ctx,['Placeholder list for review. Polish Abroad will upload the approved PDF for each policy; until then each entry shows its summary only.','Lista przykładowa do przeglądu. Polish Abroad doda zatwierdzony plik PDF każdej polityki; do tego czasu widoczne jest tylko streszczenie.']),'ec-sage'));
}

function pa_page_privacy(array $page,array $ctx): string {
    $l=$ctx['lang']; $t=static fn(array $pair)=>pa_t($pair,$l);
    $text=static fn(array $pair)=>ecs_youth_text(pa_t($pair,$l));
    return pa_wrap('privacy',pa_inner($ctx,$t(['Your information','Twoje dane']),$t(['Privacy and cookies','Prywatność i pliki cookie']),$t(['How Polish Abroad handles the information you share through this website.','Jak Polish Abroad przetwarza dane przekazane przez tę stronę.']),'hero-1')
        .ecs_youth_section($t(['01 / Who we are','01 / Kim jesteśmy']),$t(['Who is responsible for your data.','Kto odpowiada za Twoje dane.']),
            $text(['Polish Abroad (registered charity NIC102361), Holywell DiverseCity, 10–14 Bishop Street, Derry/Londonderry BT48 6PW, is the controller of the personal data collected through this website. Contact: info@polishabroad.co.uk.','Administratorem danych osobowych zbieranych przez tę stronę jest Polish Abroad (organizacja charytatywna nr NIC102361), Holywell DiverseCity, 10–14 Bishop Street, Derry/Londonderry BT48 6PW. Kontakt: info@polishabroad.co.uk.']))
        .ecs_youth_section($t(['02 / Enquiries','02 / Zapytania']),$t(['What we collect and why.','Jakie dane zbieramy i dlaczego.']),
            $text(['The enquiry and volunteer forms collect your name, email address and message. We use them only to answer you, on the basis of our legitimate interest in replying to people who contact us. We do not sell your information or use it for advertising.','Formularze zapytań i wolontariatu zbierają imię i nazwisko, adres e-mail oraz wiadomość. Używamy ich wyłącznie, aby Ci odpowiedzieć, na podstawie naszego prawnie uzasadnionego interesu w odpowiadaniu osobom, które się z nami kontaktują. Nie sprzedajemy danych ani nie używamy ich do reklam.'])
            .$text(['Form messages are kept in the website’s private inbox, which only our administrators can open, and are deleted automatically after 30 days. Please do not send documents, health details or other sensitive information through the forms.','Wiadomości z formularzy trafiają do prywatnej skrzynki strony, do której dostęp mają tylko nasi administratorzy, i są automatycznie usuwane po 30 dniach. Prosimy nie przesyłać przez formularze dokumentów, informacji o zdrowiu ani innych danych wrażliwych.'])
            .$text(['If you join the newsletter, we use your email address with your consent to send about one email a month. You can unsubscribe at any time.','Jeśli zapiszesz się do newslettera, za Twoją zgodą wysyłamy na Twój adres e-mail mniej więcej jedną wiadomość w miesiącu. Możesz zrezygnować w dowolnym momencie.']))
        .ecs_youth_section($t(['03 / Cookies','03 / Pliki cookie']),$t(['No tracking cookies.','Żadnych śledzących plików cookie.']),
            $text(['This website does not set cookies for visitors and does not use analytics, advertising or social media trackers. Our Facebook, YouTube and LinkedIn icons are plain links. Staff who sign in to edit the site receive WordPress’s own sign-in cookies, which are strictly necessary. Your cookie choices, and announcements you close, are remembered in your own browser’s storage, not in a cookie. Change your choices at any time with Cookie settings at the bottom of every page. If we ever add optional cookies, we will ask for your consent first and update this page.','Ta strona nie zapisuje plików cookie u odwiedzających i nie używa narzędzi analitycznych, reklamowych ani śledzących z mediów społecznościowych. Ikony Facebooka, YouTube i LinkedIn to zwykłe linki. Osoby z zespołu, które logują się, aby edytować stronę, otrzymują niezbędne pliki cookie logowania WordPress. Twój wybór dotyczący plików cookie oraz zamknięte ogłoszenia są zapamiętywane w pamięci Twojej przeglądarki, a nie w pliku cookie. Wybór możesz zmienić w dowolnym momencie, klikając Ustawienia cookie na dole każdej strony. Jeśli kiedyś dodamy opcjonalne pliki cookie, najpierw poprosimy o zgodę i zaktualizujemy tę stronę.']))
        .ecs_youth_section($t(['04 / Your rights','04 / Twoje prawa']),$t(['Ask, correct or delete.','Zapytaj, popraw lub usuń.']),
            $text(['Under UK data protection law you can ask for a copy of your data, ask us to correct or delete it, or object to how we use it. Email info@polishabroad.co.uk. If you are unhappy with our answer, you can complain to the Information Commissioner’s Office at ico.org.uk.','Zgodnie z brytyjskim prawem ochrony danych możesz poprosić o kopię swoich danych, ich poprawienie lub usunięcie albo sprzeciwić się ich wykorzystaniu. Napisz na info@polishabroad.co.uk. Jeśli nasza odpowiedź Cię nie zadowoli, możesz złożyć skargę do brytyjskiego urzędu ochrony danych (Information Commissioner’s Office): ico.org.uk.'])
            .pa_note($ctx,['Draft for Polish Abroad to approve before launch, including the hosting company and how long email replies are kept.','Projekt do zatwierdzenia przez Polish Abroad przed uruchomieniem strony, w tym nazwa firmy hostingowej i czas przechowywania korespondencji e-mail.'])));
}

function pa_page_accessibility(array $page,array $ctx): string {
    $l=$ctx['lang']; $t=static fn(array $pair)=>pa_t($pair,$l);
    return pa_wrap('accessibility',pa_inner($ctx,$t(['Accessibility','Dostępność']),$t(['A website more people can use.','Strona dla jak największej liczby osób.']),$t(['We design and test this website towards WCAG 2.2 Level AA.','Projektujemy i testujemy tę stronę zgodnie z WCAG 2.2 na poziomie AA.']),'community')
        .ecs_youth_section($t(['01 / What we do','01 / Co robimy']),$t(['Built in from the start.','Od samego początku.']),
            ecs_youth_text($t(['Clear headings, keyboard navigation, visible focus, readable contrast, labelled form fields, responsive layouts, an easy English/Polish switch, and a silent home-page film and slideshow that you can pause and that stay still if your device asks for reduced motion.','Czytelne nagłówki, obsługa klawiaturą, widoczny fokus, dobry kontrast, opisane pola formularzy, responsywny układ, łatwe przełączanie języka oraz cichy film i pokaz zdjęć na stronie głównej, które można zatrzymać i które pozostają nieruchome, gdy urządzenie prosi o ograniczenie ruchu.']))
            .ecs_youth_text($t(['If something does not work for you, please tell us at info@polishabroad.co.uk.','Jeśli coś nie działa, napisz do nas na info@polishabroad.co.uk.']))));
}

/** Site Features' native enquiry form slot (Harbour contact profile). The fallback shows when intake is off. */
function pa_form(array $ctx,array $fallback): string {
    // Site Features swaps this group for its native enquiry form when intake is on (HTTPS, privacy page set).
    // Otherwise visitors see this email card, so the page is never left without a way to get in touch.
    $l=$ctx['lang']; $t=static fn(array $p)=>pa_t($p,$l);
    $classes='ecs-service-link ecs-service-link--harbour-contact pa-form-fallback';
    $mail='<p class="pa-form-fallback-action"><a class="pa-btn" href="mailto:info@polishabroad.co.uk">'.esc_html($t(['Email info@polishabroad.co.uk','Napisz na info@polishabroad.co.uk'])).'</a></p>';
    return get_comment_delimited_block_content('core/group',['className'=>$classes,'layout'=>['type'=>'default'],'metadata'=>['name'=>'Enquiry form']],
        '<div class="wp-block-group '.$classes.'">'.ecs_youth_heading($t(['Send us a message','Napisz do nas']),3)
        .ecs_youth_text(pa_t($fallback,$l)).get_comment_delimited_block_content('core/html',[],$mail).'</div>');
}

/** Shared audience desk: Alderbridge's school desk behaviour in Harbour's style. */
function pa_desk(array $ctx): string {
    $l=$ctx['lang']; $t=static fn(array $p)=>pa_t($p,$l);
    $panel=static fn(string $title,string $copy,string $links)=>ecs_youth_group(ecs_youth_heading($title,3).ecs_youth_text($copy).$links,'ec-desk-audience');
    $desk=ecs_youth_heading($t(['What brings you here?','W czym możemy pomóc?']))
        .$panel($t(['New families','Nowe rodziny']),$t(['Find out how to join and what a first Saturday looks like.','Dowiedz się, jak dołączyć i jak wygląda pierwsza sobota.']),
            pa_link($ctx,'contact',$t(['Ask about joining','Zapytaj o zapisy'])).pa_link($ctx,'policies',$t(['How we keep children safe','Jak dbamy o bezpieczeństwo dzieci'])))
        .$panel($t(['Current families','Obecne rodziny']),$t(['Keep up with school news, term dates and community events.','Bądź na bieżąco z aktualnościami, terminami i wydarzeniami.']),
            pa_link($ctx,'news',$t(['School news','Aktualności szkoły'])).pa_link($ctx,'events',$t(['Term dates and events','Terminy i wydarzenia'])).pa_link($ctx,'contact',$t(['Message the school team','Napisz do zespołu szkoły'])));
    return ecs_youth_group(ecs_youth_group(ecs_youth_group($desk,'ec-audience-desk'),'ec-wrap'),'ec-section ec-desk-section','section');
}

/** Harbour's programme "signal" strip (Format / Focus / Start here). */
function pa_signal(array $ctx,string $icon,array $rows): string {
    $l=$ctx['lang']; $labels=[['When','Kiedy'],['Focus','Zakres'],['Start here','Na początek']];
    if ($icon!=='school') { $labels[0]=['Format','Forma']; }
    $o='';
    foreach ($rows as $i=>$r) { $o.=ecs_youth_group(ecs_youth_text(pa_t($labels[$i],$l),'ec-kicker').ecs_youth_text(pa_t($r,$l)),'ec-signal-item'); }
    return ecs_youth_group(ecs_youth_group($o,'ec-wrap ec-signal-grid'),'ec-signal','section');
}

function pa_render_post(array $post,string $lang): string {
    $o='';
    if (!empty($post['event'])) {
        [$date,$venue,$cost]=$post['event'][$lang];
        $o.=ecs_youth_group(ecs_youth_group(ecs_youth_text(pa_t(['Date','Data'],$lang),'ec-kicker').ecs_youth_text($date),'ec-signal-item')
            .ecs_youth_group(ecs_youth_text(pa_t(['Venue','Miejsce'],$lang),'ec-kicker').ecs_youth_text($venue),'ec-signal-item')
            .ecs_youth_group(ecs_youth_text(pa_t(['Entry','Wstęp'],$lang),'ec-kicker').ecs_youth_text($cost),'ec-signal-item'),'ec-signal-grid ec-event-facts');
    }
    foreach ($post['body'][$lang] as $para) { $o.=ecs_youth_text($para); }
    $o.=ecs_youth_text(pa_t($post['note'],$lang),'ec-demo-note');
    return $o;
}

/* ---------------- Header and footer ---------------- */
/** Social channels shown in the top bar. Admins edit them in Appearance → Editor → Header / Footer
 *  (the Social Icons block): add YouTube, Instagram etc. there when Polish Abroad has them. Verified 2026-12: Facebook only. */
function pa_social_links(array $ctx,string $class): string {
    $l=$ctx['lang'];
    // Social channels only (email lives in the footer). YouTube and LinkedIn are placeholders for the demo:
    // replace the URLs with Polish Abroad's own channels, or remove them, in Appearance → Editor → Header → Social Icons.
    $links=[['facebook','https://www.facebook.com/polishabroadNI/','Facebook'],['youtube','https://www.youtube.com/','YouTube'],['linkedin','https://www.linkedin.com/','LinkedIn']];
    $inner='';
    foreach ($links as [$service,$url,$label]) {
        $inner.=get_comment_delimited_block_content('core/social-link',['url'=>$url,'service'=>$service,'label'=>$label],'');
    }
    return get_comment_delimited_block_content('core/social-links',['className'=>$class,'openInNewTab'=>false,'size'=>'has-small-icon-size','layout'=>['type'=>'flex','flexWrap'=>'nowrap']],
        '<ul class="wp-block-social-links has-small-icon-size '.$class.'">'.$inner.'</ul>');
}

/** Main menu. Every top item opens a panel; all labels follow the RFQ structure (no "Get involved" / "Contact us"). */
function pa_menu(array $ctx): array {
    $l=$ctx['lang']; $u=$ctx['urls']; $t=static fn(array $p)=>pa_t($p,$l);
    // $key: page key, optionally "page#anchor" (anchors are section ids set with pa_anchor()).
    $link=static function(string $key,array $label,array $group,array $desc,string $icon) use ($ctx,$u,$t): array {
        [$page,$hash]=array_pad(explode('#',$key,2),2,'');
        $row=['label'=>$t($label),'url'=>$u[$page].($hash!==''?'#'.$hash:''),'group'=>$t($group),'description'=>$t($desc),'icon'=>$icon];
        $id=$ctx['ids'][$page]??0;
        return $row+(($id && $hash==='')?['postId'=>$id,'postType'=>'page']:[]);
    };
    $top=static fn(string $key,array $label,array $caption,array $desc,array $more,array $links,array $extra=[])=>array_merge(
        ['label'=>$t($label),'mode'=>'panel','url'=>$u[$key],'caption'=>$t($caption),'description'=>$t($desc),'linkLabel'=>$t($more),'columns'=>2,'postId'=>$ctx['ids'][$key],'postType'=>'page','links'=>$links],$extra);
    return [
        $top('about',['About us','O nas'],['Since 2008.','Od 2008 roku.'],['A volunteer-led charity for the Polish community in Derry/Londonderry.','Organizacja charytatywna prowadzona przez wolontariuszy dla Polaków w Derry/Londonderry.'],['About Polish Abroad','O Polish Abroad'],[
            $link('about#mission',['Our mission','Nasza misja'],['Who we are','Kim jesteśmy'],['Why we exist and what guides us.','Dlaczego działamy i co nami kieruje.'],'compass'),
            $link('about#team',['Team and volunteers','Zespół i wolontariusze'],['Who we are','Kim jesteśmy'],['The people who run our work.','Ludzie, którzy prowadzą nasze działania.'],'people'),
            $link('about#history',['Our history','Nasza historia'],['Who we are','Kim jesteśmy'],['Milestones since 2008.','Najważniejsze momenty od 2008 roku.'],'book'),
            $link('policies',['Safeguarding and policies','Ochrona dzieci i zasady'],['Accountability','Przejrzystość'],['How we keep people safe.','Jak dbamy o bezpieczeństwo.'],'shield'),
            $link('about#reports',['Reports and guides','Raporty i przewodniki'],['Accountability','Przejrzystość'],['Annual reports and documents.','Raporty roczne i dokumenty.'],'document')]),
        $top('school',['Saturday School','Szkoła sobotnia'],['Every Saturday in term time.','W każdą sobotę w czasie roku szkolnego.'],['Polish language, culture and friendship for children and young people.','Język polski, kultura i przyjaźnie dla dzieci i młodzieży.'],['About the school','O szkole'],[
            $link('school#parents',['For parents','Dla rodziców'],['Families','Rodziny'],['How the school works and what to expect.','Jak działa szkoła i czego się spodziewać.'],'people'),
            $link('school#classes',['Pupils and classes','Uczniowie i zajęcia'],['Families','Rodziny'],['Age groups, lessons and what children learn.','Grupy wiekowe, lekcje i program.'],'learning'),
            $link('school#enrolment',['Enrolment','Zapisy'],['Families','Rodziny'],['How to register your child.','Jak zapisać dziecko.'],'file'),
            $link('events#term-dates',['Term dates','Kalendarz szkolny'],['Calendar','Kalendarz'],['Saturday School dates for the year.','Terminy zajęć w tym roku.'],'star'),
            $link('news',['School news','Aktualności szkoły'],['Calendar','Kalendarz'],['Stories from the classroom.','Wiadomości z życia szkoły.'],'conversation')],
            ['feature'=>['title'=>$t(['A Saturday at the school','Sobota w naszej szkole']),'url'=>$u['school'],'postId'=>$ctx['ids']['school'],'postType'=>'page','imageId'=>(int)$ctx['media']['school']]]),
        $top('work',['Activities','Działania'],['Activities and projects.','Działania i projekty.'],['Learning, support and community life for all ages.','Edukacja, wsparcie i życie społeczności dla wszystkich.'],['All activities and projects','Wszystkie działania i projekty'],[
            $link('school',['Saturday School','Szkoła sobotnia'],['Activities','Działania'],['Polish language and culture for children.','Język i kultura polska dla dzieci.'],'book'),
            $link('support',['Information and support','Informacja i wsparcie'],['Activities','Działania'],['Services, rights and signposting.','Usługi, prawa i wskazówki.'],'hand'),
            $link('community',['Community life','Życie społeczności'],['Activities','Działania'],['Celebrations, trips and meet-ups.','Święta, wycieczki i spotkania.'],'heart'),
            $link('project',['Stronger for Tomorrow','Stronger for Tomorrow'],['Projects','Projekty'],['Our capacity-building project, 2026–28.','Nasz projekt rozwoju, 2026–28.'],'seed')]),
        $top('news',['Explore','Odkrywaj'],['News, events and memories.','Aktualności, wydarzenia i wspomnienia.'],['What is happening now, and what we have shared since 2008.','Co dzieje się teraz i co przeżyliśmy razem od 2008 roku.'],['Latest news','Najnowsze aktualności'],[
            $link('news',['News','Aktualności'],['Now','Teraz'],['Stories and updates from volunteers.','Historie i informacje od wolontariuszy.'],'conversation'),
            $link('events#upcoming',['Upcoming events','Nadchodzące wydarzenia'],['Now','Teraz'],['Celebrations, meet-ups and workshops.','Święta, spotkania i warsztaty.'],'star'),
            $link('events#past-events',['Past events','Minione wydarzenia'],['Look back','Wspomnienia'],['Trips, celebrations and school years.','Wycieczki, święta i lata szkolne.'],'globe'),
            $link('gallery',['Gallery','Galeria'],['Look back','Wspomnienia'],['Photographs from school and community life.','Zdjęcia ze szkoły i życia społeczności.'],'file')],
            ['feature'=>['title'=>$t(['Photo gallery','Galeria zdjęć']),'url'=>$u['gallery'],'postId'=>$ctx['ids']['gallery'],'postType'=>'page','imageId'=>(int)$ctx['media']['community']]]),
        $top('involved',['Take part','Działaj z nami'],['Make a difference.','Zmieniaj na lepsze.'],['Give your time, partner with us or support our work.','Podaruj swój czas, współpracuj z nami lub wesprzyj nasze działania.'],['Ways to take part','Jak się włączyć'],[
            $link('volunteer',['Volunteer','Wolontariat'],['Give time','Podaruj czas'],['Help at the school or at events.','Pomagaj w szkole lub przy wydarzeniach.'],'hand'),
            $link('involved',['Partner with us','Współpracuj z nami'],['Give time','Podaruj czas'],['Work with us on a project or event.','Wspólne projekty i wydarzenia.'],'people'),
            $link('give',['Support our work','Wesprzyj nas'],['Support','Wsparcie'],['Donations, sponsorship and gifts in kind.','Darowizny, sponsoring i wsparcie rzeczowe.'],'heart'),
            $link('contact',['Send an enquiry','Wyślij zapytanie'],['Support','Wsparcie'],['Questions in Polish or English.','Pytania po polsku lub po angielsku.'],'mail')]),
    ];
}

// Announcements: a slim bar at the top of every page and an optional pop-up. Both are ordinary blocks in the
// header/footer template parts (Appearance → Editor → Patterns → Header/Footer), so admins change the text there,
// or delete the block to switch it off. Closing either one is remembered until its text changes (site.js).
if (!defined('PA_ANNOUNCE')) { define('PA_ANNOUNCE',true); }
if (!defined('PA_POPUP')) { define('PA_POPUP',true); }

function pa_announce(array $ctx): string {
    if (!PA_ANNOUNCE) { return ''; }
    $l=$ctx['lang']; $u=$ctx['urls']; $t=static fn(array $p)=>pa_t($p,$l);
    $text='<p class="pa-announce-text"><strong>'.esc_html($t(['Saturday School','Szkoła sobotnia'])).'</strong> '
        .esc_html($t(['Enrolment for 2026–27 is open.','Trwają zapisy na rok 2026–27.']))
        .' <a href="'.esc_url($u['school'].'#enrolment').'">'.esc_html($t(['How to join','Jak dołączyć'])).'</a></p>';
    $close='<button type="button" class="pa-announce-close" hidden aria-label="'.esc_attr($t(['Close announcement','Zamknij ogłoszenie'])).'"><span aria-hidden="true">×</span></button>';
    return ecs_youth_group(ecs_youth_group(get_comment_delimited_block_content('core/paragraph',['className'=>'pa-announce-text'],$text)
        .get_comment_delimited_block_content('core/html',[],$close),'ec-wrap pa-announce-inner'),'pa-announce');
}

function pa_popup(array $ctx): string {
    if (!PA_POPUP) { return ''; }
    $l=$ctx['lang']; $u=$ctx['urls']; $t=static fn(array $p)=>pa_t($p,$l);
    $close='<button type="button" class="pa-popup-close" hidden aria-label="'.esc_attr($t(['Close','Zamknij'])).'"><span aria-hidden="true">×</span></button>';
    return ecs_youth_group(get_comment_delimited_block_content('core/html',[],$close)
        .ecs_youth_text($t(['Coming up','Wkrótce']),'pa-popup-kicker')
        .ecs_youth_heading($t(['Community meet-up','Spotkanie społeczności']),2)
        .ecs_youth_text($t(['Families, volunteers and friends are welcome. Date and venue to be confirmed.','Zapraszamy rodziny, wolontariuszy i przyjaciół. Data i miejsce zostaną potwierdzone.']))
        .pa_actions($ctx,['events'=>$t(['See events','Zobacz wydarzenia'])]),'pa-popup');
}

/** Cookie choices panel. The site sets no cookies for visitors today; the switches decide whether optional
 *  statistics or embedded media may be added later (they must check window.paConsent()). */
function pa_consent(array $ctx): string {
    $l=$ctx['lang']; $u=$ctx['urls']; $t=static fn(array $p)=>pa_t($p,$l);
    $sw=static fn(string $name,array $title,array $help,bool $locked=false)=>'<label class="pa-switch"><input type="checkbox" role="switch"'
        .($locked?' checked disabled':' name="'.$name.'"').'><span class="pa-switch-text"><span class="pa-switch-title">'.esc_html($t($title)).'</span>'
        .'<span class="pa-switch-help">'.esc_html($t($help)).'</span></span></label>';
    $html='<section class="pa-consent" hidden aria-label="'.esc_attr($t(['Cookie choices','Ustawienia plików cookie'])).'"><form class="pa-consent-form">'
        .'<div class="pa-consent-copy"><p class="pa-consent-title">'.esc_html($t(['Your privacy','Twoja prywatność'])).'</p>'
        .'<p>'.esc_html($t(['We only use what the site needs to work. Statistics and videos or maps from other sites stay off unless you allow them.','Używamy tylko tego, co niezbędne do działania strony. Statystyki oraz filmy i mapy z innych serwisów pozostają wyłączone, dopóki na nie nie pozwolisz.']))
        .' <a href="'.esc_url($u['privacy']).'">'.esc_html($t(['Privacy and cookies','Prywatność i pliki cookie'])).'</a></p></div>'
        .'<fieldset class="pa-consent-options" hidden><legend>'.esc_html($t(['Choose what you allow','Wybierz, na co się zgadzasz'])).'</legend>'
        .$sw('necessary',['Necessary','Niezbędne'],['Keeps the site working and remembers this choice. Always on.','Zapewniają działanie strony i zapamiętują ten wybór. Zawsze włączone.'],true)
        .$sw('analytics',['Statistics','Statystyki'],['Anonymous visit counts that help us improve the site.','Anonimowe statystyki odwiedzin, które pomagają ulepszać stronę.'])
        .$sw('media',['Videos and maps','Filmy i mapy'],['Content from YouTube, Facebook or map services, which may set their own cookies.','Treści z YouTube, Facebooka lub map, które mogą zapisywać własne pliki cookie.'])
        .'</fieldset><div class="pa-consent-actions">'
        .'<button type="button" class="pa-btn pa-btn--ghost" data-consent="choose" aria-expanded="false">'.esc_html($t(['Choose','Wybierz'])).'</button>'
        .'<button type="submit" class="pa-btn pa-btn--ghost" data-consent="save" hidden>'.esc_html($t(['Save choices','Zapisz wybór'])).'</button>'
        .'<button type="button" class="pa-btn pa-btn--ghost" data-consent="reject">'.esc_html($t(['Reject optional','Odrzuć opcjonalne'])).'</button>'
        .'<button type="button" class="pa-btn" data-consent="accept">'.esc_html($t(['Accept all','Akceptuj wszystkie'])).'</button>'
        .'</div></form></section>';
    return get_comment_delimited_block_content('core/html',[],$html);
}

/** Behaviour for the bar, pop-up and cookie panel (site.js), inlined so no theme or plugin file is needed. */
function pa_site_script(): string {
    $js=(string)file_get_contents(__DIR__.'/site.js');
    return get_comment_delimited_block_content('core/html',[],'<script>'.str_replace('</','<\/',$js).'</script>');
}

function pa_header(array $ctx): string {
    $l=$ctx['lang']; $u=$ctx['urls']; $t=static fn(array $p)=>pa_t($p,$l);
    $menu=pa_menu($ctx);
    // Native navigation (WordPress fallback, used when the mega menu is switched off): the same structure.
    $native='';
    foreach ($menu as $item) {
        $inner='';
        foreach ($item['links'] as $lk) { $inner.=get_comment_delimited_block_content('core/navigation-link',['label'=>$lk['label'],'url'=>$lk['url']]+(!empty($lk['postId'])?['kind'=>'post-type','type'=>'page','id'=>$lk['postId']]:['kind'=>'custom']),''); }
        $native.=get_comment_delimited_block_content('core/navigation-submenu',['label'=>$item['label'],'url'=>$item['url'],'kind'=>'post-type','type'=>'page','id'=>$item['postId']],$inner);
    }
    $p=static fn(string $class,string $html)=>get_comment_delimited_block_content('core/paragraph',['className'=>$class],'<p class="'.$class.'">'.$html.'</p>');
    // Top bar: social channels on the left; Saturday School and Safeguarding on the right (the EN/PL switcher sits after them).
    $quick=static fn(string $class,string $url,array $full,array $short)=>$p('ec-utility-item '.$class,'<a href="'.esc_url($url).'"><span class="ec-utility-full">'.esc_html($t($full)).'</span><span class="ec-utility-short">'.esc_html($t($short)).'</span></a>');
    $utility=ecs_youth_group(ecs_youth_group(
        ecs_youth_group($p('ec-utility-label',esc_html($t(['Follow us','Obserwuj nas']))).pa_social_links($ctx,'pa-social pa-social--top'),'ec-utility-contacts')
        .ecs_youth_group($quick('ec-quick-school',$u['school'],['Saturday School','Szkoła sobotnia'],['School','Szkoła'])
            .$quick('ec-quick-safeguarding',$u['policies'],['Safeguarding','Ochrona dzieci'],['Safeguarding','Ochrona dzieci']),'ec-utility-links'),'ec-wrap ec-utility-row'),'ec-utility');
    $brand=ecs_youth_group(get_comment_delimited_block_content('core/site-logo',['width'=>148,'className'=>'ec-brand-logo','isLink'=>true],'')
        .get_comment_delimited_block_content('core/site-title',['level'=>0,'className'=>'ec-brand screen-reader-text'],''),'ec-brand-lockup');
    $nav=get_comment_delimited_block_content('elcomware/mega-navigation',['menu'=>$menu,'hover'=>false,'label'=>$t(['Main navigation','Menu główne'])],'')
        .ecs_youth_group(get_comment_delimited_block_content('core/navigation',['overlayMenu'=>'mobile','ariaLabel'=>$t(['Main navigation','Menu główne']),'className'=>'ec-navigation','openSubmenusOnClick'=>true],$native),'ec-native-nav');
    $action=$p('ec-support-action','<a href="'.esc_url($u['contact']).'">'.esc_html($t(['Send an enquiry','Wyślij zapytanie'])).'</a>');
    $inner=pa_announce($ctx).$utility.ecs_youth_group($brand.$nav.$action,'ec-wrap ec-nav-row');
    return get_comment_delimited_block_content('core/group',['anchor'=>'ec-top','className'=>'ec-mast ec-preset--youth','layout'=>['type'=>'default']],'<div id="ec-top" class="wp-block-group ec-mast ec-preset--youth">'.$inner.'</div>');
}

// Home hero photo style: 'kenburns' (slow zoom and pan with crossfade), 'fade' (crossfade only) or 'still' (no motion).
// Admins can also change it later: hero block → Advanced → Additional CSS class (pa-cine--kenburns / --fade / --still).
// Home hero media: 'auto' (film when the files exist, otherwise the photo slideshow), 'video' or 'images'.
// Admins can switch later in the hero block's settings (Hero media: Images / Video).
if (!defined('PA_HERO_MODE')) { define('PA_HERO_MODE','auto'); }
if (!defined('PA_HERO_STYLE')) { define('PA_HERO_STYLE','kenburns'); }
if (!defined('PA_NEWSLETTER_ACTION')) { define('PA_NEWSLETTER_ACTION',''); }

function pa_footer(array $ctx): string {
    // Structure learned from the Auvrell preset footer: a statement band with one outlined action, a brand column
    // with contact rows, three titled link columns (icon + subtitle) divided by hairlines, and a three-part legal bar.
    // Everything is ordinary blocks, so admins can edit text, links and social icons in Appearance → Editor → Footer.
    $l=$ctx['lang']; $u=$ctx['urls']; $t=static fn(array $p)=>pa_t($p,$l);
    $para=static fn(string $class,string $html)=>get_comment_delimited_block_content('core/paragraph',['className'=>$class],'<p class="'.$class.'">'.$html.'</p>');
    $a=static fn(string $url,string $label)=>'<a href="'.esc_url($url,['https','http','mailto']).'">'.esc_html($label).'</a>';
    $h=static fn(string $class,string $text,int $level=2)=>get_comment_delimited_block_content('core/heading',['level'=>$level,'className'=>$class],'<h'.$level.' class="wp-block-heading '.$class.'">'.esc_html($text).'</h'.$level.'>');
    // A link row: the icon is drawn by CSS from the pa-fi--{icon} class, so the paragraph stays plain and editable.
    $row=static fn(string $icon,string $url,string $label)=>$para('pa-foot-link pa-fi pa-fi--'.$icon,$a($url,$label));
    $col=static fn(string $icon,string $title,string $sub,array $rows)=>ecs_youth_group($h('pa-foot-title pa-fi pa-fi--'.$icon,$title).$para('pa-foot-sub',esc_html($sub)).implode('',$rows),'pa-foot-col');
    // Newsletter sign-up. With a provider (PA_NEWSLETTER_ACTION = its https form URL) the form posts there.
    // Until then site.js turns the sign-up into a ready-to-send email to the office (and says so on screen),
    // so the visitor's address never goes into a URL and nothing fails silently.
    $nl_id='pa-newsletter-email-'.$l;
    $provider=PA_NEWSLETTER_ACTION!=='';
    $nl_form='<form class="pa-newsletter-form"'.($provider
            ?' action="'.esc_url(PA_NEWSLETTER_ACTION,['https']).'" method="post" target="_blank" rel="noopener"'
            :' action="mailto:info@polishabroad.co.uk" method="post" enctype="text/plain" data-pa-mailto="info@polishabroad.co.uk"'
                .' data-pa-subject="'.esc_attr($t(['Newsletter sign-up','Zapis do newslettera'])).'"'
                .' data-pa-body="'.esc_attr($t(['Please add this address to the Polish Abroad newsletter:','Proszę dodać ten adres do newslettera Polish Abroad:'])).'"').'>'
        .'<p class="pa-newsletter-title">'.esc_html($t(['Newsletter, about once a month','Newsletter, mniej więcej raz w miesiącu'])).'</p>'
        .'<div class="pa-newsletter-field"><label for="'.$nl_id.'">'.esc_html($t(['Email address','Adres e-mail'])).'</label>'
        .'<input id="'.$nl_id.'" type="email" name="EMAIL" autocomplete="email" required placeholder="'.esc_attr($t(['Your email address','Twój adres e-mail'])).'"></div>'
        .'<button type="submit">'.esc_html($t(['Sign up','Zapisz się'])).'</button>'
        .'<label class="pa-newsletter-consent"><input type="checkbox" name="CONSENT" value="yes" required> <span>'
        .esc_html($t(['I agree to receive Polish Abroad emails. See our','Zgadzam się na e-maile od Polish Abroad. Zobacz']))
        .' <a href="'.esc_url($u['privacy']).'">'.esc_html($t(['privacy notice','informację o prywatności'])).'</a>.</span></label>'
        .'<p class="pa-newsletter-status" role="status" hidden data-pa-done="'.esc_attr($t(['Your email app should now open with the request ready to send. If it does not, write to info@polishabroad.co.uk.','Powinien otworzyć się program pocztowy z gotową wiadomością. Jeśli tak się nie stanie, napisz na info@polishabroad.co.uk.'])).'"></p></form>';
    // Decorative hairline drawing of a rising bridge rail, as in the Auvrell band (hidden from screen readers).
    $f=static fn(float $x):float=>round(232-150*pow(sin(($x-8)/544*M_PI/2),1.6),1);
    $d='M8 232'; for ($x=22;$x<=552;$x+=14) { $d.=' L'.$x.' '.$f($x); }
    $cables=''; for ($x=40;$x<=540;$x+=25) { $cables.='<line x1="'.$x.'" y1="'.$f($x).'" x2="'.$x.'" y2="236"/>'; }
    $art='<svg class="pa-foot-art" viewBox="0 0 560 240" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="1">'
        .'<path d="'.$d.'" stroke-width="1.6"/><path d="M8 236 H552"/>'.$cables.'</svg>';
    $band=ecs_youth_group(ecs_youth_group(
        ecs_youth_group($para('pa-foot-kicker',esc_html($t(['Polish Abroad · Derry/Londonderry','Polish Abroad · Derry/Londonderry'])))
            .$h('pa-foot-statement',$t(['A Polish home in the North West, since 2008.','Polski dom na północnym zachodzie, od 2008 roku.'])),'pa-foot-band-copy')
        .get_comment_delimited_block_content('core/html',[],$art)
        .$para('pa-foot-action pa-fi pa-fi--mail',$a($u['contact'],$t(['Send an enquiry','Wyślij zapytanie']))),
        'ec-wrap pa-foot-band-inner'),'pa-foot-band','section');
    $brand=ecs_youth_group(get_comment_delimited_block_content('core/site-logo',['width'=>170,'className'=>'pa-foot-logo'],'')
        .$para('pa-foot-label',esc_html($t(['Registered charity NIC102361','Organizacja charytatywna nr NIC102361'])))
        .$para('pa-foot-contact pa-fi pa-fi--pin','Holywell DiverseCity, 10–14 Bishop Street<br>Derry/Londonderry BT48 6PW')
        .$para('pa-foot-contact pa-fi pa-fi--mail',$a('mailto:info@polishabroad.co.uk','info@polishabroad.co.uk'))
        .get_comment_delimited_block_content('core/html',[],$nl_form),'pa-foot-brand');
    $cols=$col('compass',$t(['Discover','Poznaj nas']),$t(['Who we are and what we do','Kim jesteśmy i co robimy']),[
            $row('people',$u['about'],$t(['About us','O nas'])),
            $row('book',$u['school'],$t(['Saturday School','Szkoła sobotnia'])),
            $row('hand',$u['support'],$t(['Information and support','Informacja i wsparcie'])),
            $row('heart',$u['community'],$t(['Community life','Życie społeczności'])),
            $row('seed',$u['project'],'Stronger for Tomorrow')])
        .$col('star',$t(['Explore','Odkrywaj']),$t(['News, dates and memories','Aktualności, terminy i wspomnienia']),[
            $row('chat',$u['news'],$t(['News','Aktualności'])),
            $row('calendar',$u['events'].'#upcoming',$t(['Upcoming events','Nadchodzące wydarzenia'])),
            $row('calendar',$u['events'].'#term-dates',$t(['Term dates','Kalendarz szkolny'])),
            $row('clock',$u['events'].'#past-events',$t(['Past events','Minione wydarzenia'])),
            $row('camera',$u['gallery'],$t(['Gallery','Galeria']))])
        .$col('hand',$t(['Take part','Działaj z nami']),$t(['Time, skills and support','Czas, umiejętności i wsparcie']),[
            $row('people',$u['volunteer'],$t(['Volunteer','Wolontariat'])),
            $row('link',$u['involved'],$t(['Partner with us','Współpracuj z nami'])),
            $row('heart',$u['give'],$t(['Support our work','Wesprzyj nas'])),
            $row('mail',$u['contact'],$t(['Send an enquiry','Wyślij zapytanie'])),
            $row('shield',$u['policies'],$t(['Safeguarding','Ochrona dzieci']))]);
    $main=ecs_youth_group($brand.$cols,'ec-wrap pa-foot-main');
    $legal=ecs_youth_group(ecs_youth_group(
        $para('pa-foot-copy','© '.gmdate('Y').' Polish Abroad · '.esc_html($t(['Registered charity NIC102361','Organizacja charytatywna nr NIC102361'])))
        .$para('pa-foot-small pa-fi pa-fi--shield',$a($u['privacy'],$t(['Privacy and cookies','Prywatność i cookie'])).' · '.$a('#cookie-settings',$t(['Cookie settings','Ustawienia cookie'])).' · '.$a($u['accessibility'],$t(['Accessibility','Dostępność'])).' · '.$a($u['policies'],$t(['Policies','Zasady'])))
        .$para('pa-foot-credit',esc_html($t(['Designed by','Projekt:'])).' '.$a('https://github.com/elcomware','Elcomware')),'ec-wrap pa-foot-legal-inner'),'pa-foot-legal');
    // Side rail: one navy column of square tiles (line icon + short label), the same icons as the footer.
    // Quick links show on wide screens; Back to top is the last tile everywhere and appears after scrolling (site.js).
    $tile=static fn(string $url,string $icon,string $label,string $extra='')=>'<a class="pa-rail-item pa-fi--'.$icon.$extra.'" href="'.esc_url($url).'"><span class="pa-rail-text">'.esc_html($label).'</span></a>';
    $rail='<nav class="pa-rail-links" aria-label="'.esc_attr($t(['Quick links','Szybkie linki'])).'">'
        .$tile($u['school'],'book',$t(['School','Szkoła']))
        .$tile($u['events'],'calendar',$t(['Events','Wydarzenia']))
        .$tile($u['contact'],'mail',$t(['Enquire','Zapytaj'])).'</nav>'
        .'<a class="pa-rail-item pa-rail-top" href="#top"><span class="pa-rail-text">'.esc_html($t(['Top','Na górę'])).'</span></a>';
    $top=get_comment_delimited_block_content('core/html',[],'<div class="pa-rail">'.$rail.'</div>');
    return ecs_youth_group($band.$main.$legal.$top.pa_popup($ctx).pa_consent($ctx).pa_site_script(),'ec-footer pa-foot ec-preset--youth');
}
