<?php
/**
 * inc/site-setup/dead-links.php: outside addresses that no longer answer.
 *
 * Taken from a full crawl of the live site (unknown host, 404, 410 and 5xx
 * answers). Site Setup corrects the typing slips and points every other
 * address to the Internet Archive copy nearest the article's publication
 * year, so readers still reach the source.
 *
 * @package Bismika_Allahuma
 * @since   3.0.1
 */

defined( 'ABSPATH' ) || exit;

return array(
	/* Typing slips and moved addresses: corrected in place. */
	'replace' => array(
		'http://www.islamic-awareness.o/' => 'https://www.islamic-awareness.org/',
		'http://www.islamicamagazine.co/' => 'http://www.islamicamagazine.com/',
		'http://islamtomorrow.com/dawah&gt' => 'http://islamtomorrow.com/dawah',
		'http://www.menj.org/' => 'https://menj.me/',
	),
	/* Gone: pointed to the archived copy. */
	'archive' => array(
		'http://drupalmalaysia.org/Islam',
		'http://f24.parsimony.net/forum54389/messages/29244.htm',
		'http://groups.google.com/group/PZSDFTP/web/was-jesus-son-of-mary-ascended',
		'http://home.earthlink.net/~pgwhacker/ChristianOrigins/PaganChrists.html',
		'http://home.olemiss.edu/~hickling/',
		'http://home.olemiss.edu/~hickling/alarm.wav',
		'http://home.olemiss.edu/~hickling/allwell.wav',
		'http://home.olemiss.edu/~hickling/attack.wav',
		'http://home.olemiss.edu/~hickling/distress.wav',
		'http://homepages.haqq.com.au/salam/misc/qurayza.html',
		'http://interfaith.mmuzone.com/',
		'http://interfaith.mmuzone.com/?cat=10',
		'http://interfaith.mmuzone.com/?p=15',
		'http://islamplanet.jeeran.com/mercy and peace.html',
		'http://kalamullah.com/videos.html',
		'http://leb.net/~aljadid/classics/0422salloum.html',
		'http://my.athenet.net/~nrsprntg/stpindex.html',
		'http://pages.ca.inter.net/~oblio/supp13D.htm',
		'http://resistance.jeeran.com/zionism/ajourney.html',
		'http://spl.haxial.net/religion/moses/',
		'http://sunearth.gsfc.nasa.gov/eclipse/SEhelp/TimeZone.html',
		'http://video.google.com/videoplay?docid=-8674951077890290774&hl=en',
		'http://wings.buffalo.edu/sa/muslim/library/jesus-say/contents.html',
		'http://www.aalalbayt.org/en/',
		'http://www.aalalbayt.org/en/newsconference14-2.html',
		'http://www.admashmc.com/',
		'http://www.ageofconsent.com/ageofconsent.htm',
		'http://www.ageofconsent.com/comments/numberone.htm',
		'http://www.alinaam.org.za/library/homos.htm',
		'http://www.allaahuakbar.net/shiites/shia_belief_concerning_taqiyyah.htm',
		'http://www.allaahuakbar.net/tableegi_jamaat/index.htm',
		'http://www.altmuslim.com/perm.php?id=1639_0_25_0_C22',
		'http://www.biblebelievers.com/Hills_KJVD_Chapter5.htm',
		'http://www.bmtlink.web.id/orentasi.htm',
		'http://www.erguncaner.com/new/',
		'http://www.erguncaner.com/new/latestnews/latestnewsID004.asp',
		'http://www.eup.ed.ac.uk/newweb/journals/Quran/index.html',
		'http://www.evilbible.com/Murder.htm',
		'http://www.faithfreedom.org/forum/viewtopic.php?p=147942&highlight=',
		'http://www.faithfreedom.org/forum/viewtopic.php?t=1044',
		'http://www.faithfreedom.org/forum2/viewtopic.php?p=16712&highlight=',
		'http://www.holocaustforgotten.com/Lucaire.htm',
		'http://www.humanitas-international.org/showcase/chronography/documents/luther-jews.htm',
		'http://www.hyahya.org/',
		'http://www.ibiblio.org/herbmed/neat-stuff/hepatit.html',
		'http://www.igha.org/pmu_link.html',
		'http://www.inerrancyexposed.com/bethlehem.html',
		'http://www.islamicamagazine.com/media/pdf/open/b/openletter-8238DA.pdf',
		'http://www.islamlife.com/down/if-you-love-allah.pdf',
		'http://www.islamophobia.org/readarticle.php?article_id=80',
		'http://www.islamworld.net/compwomen.html',
		'http://www.islamworld.net/neverwas.html',
		'http://www.ismailfaruqi.net/',
		'http://www.john-don-lapre-world.com/',
		'http://www.julthefool.com/index.php?/archives/108-Losing-my-religion.html',
		'http://www.moviesatthemall.com/pg13.html',
		'http://www.muhammad.net/mg/muhammadG18.htm',
		'http://www.myrannat.com/isgod/wesam.php',
		'http://www.nccbuscc.org/nab/bible/luke/luke2.htm',
		'http://www.religion-online.org/cgi-bin/relsearchd.dll/showchapter?chapter_id=1201',
		'http://www.religion-online.org/cgi-bin/relsearchd.dll/showchapter?chapter_id=1541',
		'http://www.secularislam.net/archives/000017.html',
		'http://www.shahkirit.com/',
		'http://www.socinian.org/philo.html',
		'http://www.suite101.com/article.cfm/4205/19933',
		'http://www.surgical-tutor.org.uk/',
		'http://www.theinimitablequran.com/ABriefHistoryOfTheQuranicChallenge.html',
		'http://www.theinimitablequran.com/InimitableFeatures.html',
		'http://www.thetruecall.com/home/modules.php?name=News&file=article',
		'http://www.unhabitat.org/downloads/docs/3546_3490_ILP 6.doc',
		'http://www1.uni-bremen.de/~wie/ww_tc.html',
		'http://zaidshakir.com/\\mp3\\responsetopope.mp3',
		'https://theindianmuslim.wordpress.com/2015/06/24/a-jaw-breaking-response-to-p-n-oak-and-his-lies/',
	),
);
