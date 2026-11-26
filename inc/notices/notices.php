<?php
/**
 * Notice pages: 404 on the live site, and saved pages for the moments when
 * WordPress cannot draw one (400, 401, 403, 500, 502, 503 and a database
 * outage).
 *
 * The saved pages are the theme itself: the site renders each notice through
 * the real header, footer and stylesheets, and the result is written to
 * wp-content/bismika-notices/. Three WordPress drop-ins (maintenance.php,
 * php-error.php, db-error.php) and, where the server reads .htaccess, a set of
 * ErrorDocument lines serve those files with the right status code. None of
 * them needs PHP, the database or the theme to be working at that moment.
 *
 * Drop-ins carry the marker below. Files without it belong to someone else and
 * are left alone. Switching to another theme removes everything written here.
 *
 * @package Bismika_Allahuma
 * @since   3.0.1
 */

defined( 'ABSPATH' ) || exit;

const BISMIKA_NOTICE_MARK = 'Bismika notice page';

/** Codes saved as files: key => [ file, HTTP status, family ]. */
function bismika_notice_files() {
	return array(
		'400' => array( '400.html', 400, 'request' ),
		'401' => array( '401.html', 401, 'request' ),
		'403' => array( '403.html', 403, 'request' ),
		'404' => array( '404.html', 404, 'request' ),
		'500' => array( '500.html', 500, 'server' ),
		'502' => array( '502.html', 502, 'server' ),
		'503' => array( '503.html', 503, 'maintenance' ),
		'db'  => array( 'db.html', 503, 'server' ),
	);
}

/** Folder for the saved pages. */
function bismika_notice_dir() {
	return trailingslashit( WP_CONTENT_DIR ) . 'bismika-notices';
}

/**
 * Words for one notice, with Theme Options applied.
 *
 * @param string $code Key from bismika_notice_files().
 * @return array{number:string,label:string,family:string,kicker:string,title:string,text:string,when:string,ref:bool,search:bool,actions:array,follow:array}
 */
function bismika_notice_text( $code ) {
	$home    = home_url( '/' );
	$contact = function_exists( 'bismika_contact_url' ) ? bismika_contact_url() : $home;
	$retry   = array( __( 'Try again', 'bismika' ), '', true ); // An empty link reloads the page that failed.
	$go_home = array( __( 'Return to the front page', 'bismika' ), $home, false );
	$write   = array( __( 'Write to the editor', 'bismika' ), $contact, false );

	$d = array(
		'400' => array( __( 'Request not understood', 'bismika' ), __( 'Garbled beyond recovery', 'bismika' ), __( 'The server could not make sense of this request. We have read Answering Islam for years, so that is quite an achievement. Check the address, or begin again from the front page.', 'bismika' ), array( array( __( 'Return to the front page', 'bismika' ), $home, true ), $write ), false, false ),
		'401' => array( __( 'Sign-in required', 'bismika' ), __( 'Invitation only, like Nicaea', 'bismika' ), __( 'This room is open only to the editors of Bismika Allahuma. Unlike the bishops of 325, we publish every decision we reach, and every response on this site remains free to read.', 'bismika' ), array( array( __( 'Return to the front page', 'bismika' ), $home, true ), $write ), false, false ),
		'403' => array( __( 'Access refused', 'bismika' ), __( 'Shouting will not open this door', 'bismika' ), __( 'Our security rules stopped this request. Sam Shamoun has tested the shouting method on our arguments for years, with the same result. If a link on our own site brought you here, tell the editor and we will put it right.', 'bismika' ), array( array( __( 'Return to the front page', 'bismika' ), $home, true ), $write ), false, false ),
		'404' => array( __( 'Missing page', 'bismika' ), (string) bismika_opt( 'bismika_notice_404_title' ), (string) bismika_opt( 'bismika_notice_404_text' ), array( array( __( 'Return to the front page', 'bismika' ), $home, true ), array( __( 'New here? Start Here', 'bismika' ), function_exists( 'bismika_page_url' ) && bismika_page_url( 'start-here' ) ? bismika_page_url( 'start-here' ) : $home, false ) ), false, true ),
		'500' => array( __( 'Server error', 'bismika' ), (string) bismika_opt( 'bismika_notice_500_title' ), (string) bismika_opt( 'bismika_notice_500_text' ), array( $retry, $go_home ), true, false ),
		'502' => array( __( 'Server error', 'bismika' ), __( 'Still waiting for the return', 'bismika' ), __( 'The part of the server that builds our pages has gone quiet. Christians have waited two thousand years for a promised return within their generation; this one usually takes a minute or two. Please try again shortly.', 'bismika' ), array( $retry, $go_home ), false, false ),
		'503' => array( __( 'Scheduled maintenance', 'bismika' ), (string) bismika_opt( 'bismika_maint_title' ), (string) bismika_opt( 'bismika_maint_text' ), array( $retry ), false, false ),
		'db'  => array( __( 'Archive unavailable', 'bismika' ), (string) bismika_opt( 'bismika_notice_db_title' ), (string) bismika_opt( 'bismika_notice_db_text' ), array( $retry ), true, false ),
	);
	$code = isset( $d[ $code ] ) ? $code : '404';
	$row  = $d[ $code ];
	$file = bismika_notice_files()[ $code ];

	$follow = array();
	if ( 'request' !== $file[2] ) {
		foreach ( array( 'telegram' => 'Telegram', 'youtube' => 'YouTube', 'whatsapp' => 'WhatsApp' ) as $net => $label ) {
			$url = (string) bismika_opt( 'bismika_social_' . $net );
			if ( '' !== $url ) {
				$follow[ $label ] = $url;
			}
		}
	}
	$quips = array_merge( array( array( $row[1], $row[2] ) ), bismika_notice_quips( $code ) );
	return array(
		'quips'   => $quips,
		'number'  => 'db' === $code ? '503' : $code,
		'label'   => '503' === $code ? __( 'Maintenance', 'bismika' ) : __( 'Error', 'bismika' ),
		'family'  => $file[2],
		'kicker'  => $row[0],
		'title'   => $row[1],
		'text'    => $row[2],
		'when'    => '503' === $code ? (string) bismika_opt( 'bismika_maint_when' ) : '',
		'ref'     => $row[4],
		'search'  => $row[5],
		'actions' => $row[3],
		'follow'  => $follow,
	);
}

/**
 * More lines for each notice. One is picked at random on every visit, by
 * notice.js on the saved pages and by PHP on the live 404. The heading and
 * message set in Theme Options always join the pool. The lines jab at
 * Christian doctrine, Paul and the polemicists the site answers, never at
 * the disciples of Jesus (restored in 3.0.91 after 3.0.1's plain wording).
 *
 * @param string $code Key from bismika_notice_files().
 * @return array<int, array{0:string,1:string}>
 */
function bismika_notice_quips( $code ) {
	$q = array(
		'400' => array(
			array( __( 'This request reads like Ali Sina’s Arabic', 'bismika' ), __( 'The server could not parse a single word of it. Check the address, or begin again from the front page.', 'bismika' ) ),
			array( __( 'Edited by Jochen Katz', 'bismika' ), __( 'This request arrived so mangled that we assumed it had passed through the Answering Islam editorial desk. Check the address and try again.', 'bismika' ) ),
			array( __( 'Lost in translation', 'bismika' ), __( 'Somewhere between the link and the server, the meaning slipped, much as it did between Aramaic, Greek and the King James. Check the address and try again.', 'bismika' ) ),
			array( __( 'A few variants of its own', 'bismika' ), __( 'The New Testament manuscripts differ among themselves in more places than the New Testament has words. This request picked up a few variants on the way to our server. Check the address, or begin again from the front page.', 'bismika' ) ),
			array( __( 'Three translations deep', 'bismika' ), __( 'The Douay-Rheims rendered Jerome’s Latin, which rendered Greek copies of words first spoken in Aramaic. This request passed through fewer hands and still arrived garbled. Check the address, or begin again from the front page.', 'bismika' ) ),
			array( __( 'Harmonised beyond recognition', 'bismika' ), __( 'Tatian stitched four Gospels into one, and the Syriac churches read his patchwork for centuries. Stitching did not help this request either. Check the address, or begin again from the front page.', 'bismika' ) ),
			array( __( 'Read like Robert Morey’s archaeology', 'bismika' ), __( 'Robert Morey looked at a statue from Hazor and saw the god of the Muslims, which its excavator never did. Our server looked at this request and saw nothing at all. Check the address, or begin again from the front page.', 'bismika' ) ),
			array( __( 'Ali Sina’s terms and conditions', 'bismika' ), __( 'Ali Sina offers his famous cash prize to anyone who can prove him wrong, on terms he wrote himself. This request also seems to have written its own rules, and the server declined them. Check the address, or begin again from the front page.', 'bismika' ) ),
			array( __( 'A few dots moved', 'bismika' ), __( 'Christoph Luxenberg turned the houris of paradise into white grapes by moving a few dots. Somebody moved a few characters in this address as well. Check the address, or begin again from the front page.', 'bismika' ) ),
			array( __( 'Joseph’s two fathers', 'bismika' ), __( 'Matthew names Joseph’s father Jacob and Luke names him Heli. Our server and this request disagree on even more than that. Check the address, or begin again from the front page.', 'bismika' ) ),
			array( __( 'Added by a later hand', 'bismika' ), __( 'The woman taken in adultery is missing from the earliest manuscripts of John, and a later hand added her. Something was added to this address too. Check the address, or begin again from the front page.', 'bismika' ) ),
			array( __( 'Quoted like Jihad Watch quotes 9:5', 'bismika' ), __( 'Robert Spencer reads Qur’an 9:5 with the verses around it cut away, and it stops making sense. This request has the same problem. Check the address, or begin again from the front page.', 'bismika' ) ),
			array( __( 'Allah on every page', 'bismika' ), __( 'Missionaries call Allah a pagan name, then print it on every page of the Arabic Bible. This request contradicts itself in much the same way. Check the address, or begin again from the front page.', 'bismika' ) ),
			array( __( 'Tongues with no interpreter', 'bismika' ), __( 'Paul told the Corinthians to keep silent when no one could interpret a tongue. No one could interpret this request, so the server kept silent. Check the address, or begin again from the front page.', 'bismika' ) ),
			array( __( 'Sixty-six, seventy-three or eighty-one', 'bismika' ), __( 'Protestants count sixty-six books in the Bible, Catholics seventy-three and the Ethiopian church eighty-one. Our server could not count this request at all. Check the address, or begin again from the front page.', 'bismika' ) ),
			array( __( 'Two orders of creation', 'bismika' ), __( 'Genesis makes the animals before man in its first chapter and after him in its second. This request arrived in an order the server could not follow either. Check the address, or begin again from the front page.', 'bismika' ) ),
			array( __( 'Bound in by mistake', 'bismika' ), __( 'Codex Sinaiticus binds the Shepherd of Hermas into its New Testament, a book later Bibles dropped. This request carries something that does not belong in it either. Check the address, or begin again from the front page.', 'bismika' ) ),
			array( __( 'A unicorn in the address', 'bismika' ), __( 'The translators of 1611 put a unicorn into Deuteronomy for a wild ox. Our server will not invent a unicorn to make sense of this request. Check the address, or begin again from the front page.', 'bismika' ) ),
			array( __( 'Checked like Walid Shoebat’s past', 'bismika' ), __( 'Walid Shoebat’s tale of a terrorist youth fell apart when CNN checked the details in 2011. This request fell apart at the first check too. Check the address, or begin again from the front page.', 'bismika' ) ),
			array( __( 'Young woman, then virgin', 'bismika' ), __( 'Matthew read Isaiah in Greek, where the young woman of the Hebrew had become a virgin. This request also changed somewhere between sender and server. Check the address, or begin again from the front page.', 'bismika' ) ),
		),
		'401' => array(
			array( __( 'Closed, like the canon', 'bismika' ), __( 'Some books were voted out of the Bible by councils. This page is simply locked to the editors, and every published response remains free to read.', 'bismika' ) ),
			array( __( 'Clergy only', 'bismika' ), __( 'For a thousand years the Church kept scripture from the laity. We keep only this back room from you, and the whole archive stays open.', 'bismika' ) ),
			array( __( 'Sealed like the Vatican archives', 'bismika' ), __( 'The Vatican kept its archives shut for centuries, and scholars still apply to read them. This room is for our editors alone. Every published response remains free to read.', 'bismika' ) ),
			array( __( 'Latin only', 'bismika' ), __( 'For a thousand years the Mass was said in a language most of the congregation could not follow. This page speaks only to our editors; everything we publish is in plain English. Every published response remains free to read.', 'bismika' ) ),
			array( __( 'On the Index', 'bismika' ), __( 'The Church kept an Index of Forbidden Books until 1966. We keep no such list: this page is locked for the editors, and nothing else. Every published response remains free to read.', 'bismika' ) ),
			array( __( 'Licence required', 'bismika' ), __( 'After 1409 an Englishman needed a bishop’s licence to read an English Bible. We ask a licence only for this back room. Every published response remains free to read.', 'bismika' ) ),
			array( __( 'Tyndale paid more', 'bismika' ), __( 'William Tyndale was strangled and burned in 1536 for putting the Bible into English. This page only asks you to sign in. Every published response remains free to read.', 'bismika' ) ),
			array( __( 'A mystery, said the council', 'bismika' ), __( 'When the Trinity resists explanation, the Church calls it a mystery and closes the discussion. This door is closed for a simpler reason: it is for editors. Every published response remains free to read.', 'bismika' ) ),
			array( __( 'Sign the creed at the door', 'bismika' ), __( 'Nicaea sent home the bishops who would not sign its creed. We ask only our editors to sign in here. Every published response remains free to read.', 'bismika' ) ),
			array( __( 'Priest and penitent only', 'bismika' ), __( 'Some rooms in a church admit only a priest and one sinner. This one admits only our editors. Every published response remains free to read.', 'bismika' ) ),
			array( __( 'Knowledge for the initiated', 'bismika' ), __( 'The Gnostics kept their saving knowledge for a chosen few. We keep only a sign-in screen; the knowledge is in the articles. Every published response remains free to read.', 'bismika' ) ),
			array( __( 'Decided by bishops', 'bismika' ), __( 'Some three hundred bishops at Nicaea decided what the faithful would believe. A handful of editors here decide only what to publish next. Every published response remains free to read.', 'bismika' ) ),
			array( __( 'No apostolic succession needed', 'bismika' ), __( 'The Church traces its authority through an unbroken chain of bishops. Our editors need only a password. Every published response remains free to read.', 'bismika' ) ),
			array( __( 'Private revelation', 'bismika' ), __( 'Paul received his gospel by a private revelation that no one else could check, as he tells the Galatians. This page is private too, though everything we publish carries its sources. Every published response remains free to read.', 'bismika' ) ),
			array( __( 'One lock, seven seals', 'bismika' ), __( 'The scroll in Revelation carries seven seals. This page carries one lock, and our editors hold the key. Every published response remains free to read.', 'bismika' ) ),
			array( __( 'All things to all men', 'bismika' ), __( 'Paul became a Jew to the Jews and lawless to the lawless when it suited his mission. Our rule bends for no one: this room is for editors. Every published response remains free to read.', 'bismika' ) ),
			array( __( 'No boyhood in Turkey required', 'bismika' ), __( 'Ergun Caner rose to a seminary deanship on tales of a Muslim boyhood in Turkey that public records placed in Ohio. We ask for no story at this door, only an editor’s password. Every published response remains free to read.', 'bismika' ) ),
			array( __( 'No shortcut through purgatory', 'bismika' ), __( 'The medieval Church sold shortcuts through purgatory. Our only gate is a sign-in screen, and it sells nothing. Every published response remains free to read.', 'bismika' ) ),
			array( __( 'Not on the rapture list', 'bismika' ), __( 'Some preachers keep a list of who will be caught up at the rapture. Our list is shorter: the editors, and only for this room. Every published response remains free to read.', 'bismika' ) ),
			array( __( 'Members of Answering Islam need not apply', 'bismika' ), __( 'Jochen Katz would enjoy a look behind this door. It opens for our editors, and the rest of the site already answers him. Every published response remains free to read.', 'bismika' ) ),
		),
		'403' => array(
			array( __( 'Quoted out of context', 'bismika' ), __( 'Robert Spencer’s quotations of the Qur’an have a habit of stopping one verse too early. Our firewall stopped this request at the first line. If our own link brought you here, tell the editor.', 'bismika' ) ),
			array( __( 'Volume is no password', 'bismika' ), __( 'Sam Shamoun has spent years treating volume as an argument. Our firewall is unmoved by either. If a link on our own site brought you here, tell the editor.', 'bismika' ) ),
			array( __( 'Excommunicated, briefly', 'bismika' ), __( 'Our security rules turned this request away. Unlike a council anathema, it lapses on its own. If a link on our site brought you here, tell the editor.', 'bismika' ) ),
			array( __( 'Anathema, without the curse', 'bismika' ), __( 'Church councils closed their decrees with a curse on anyone who disagreed. Our firewall turned this request away and cursed no one. If a link on our own site brought you here, tell the editor.', 'bismika' ) ),
			array( __( 'Exiled, like Arius', 'bismika' ), __( 'Constantine exiled Arius for teaching that the Son was created. Our firewall exiled this request for a smaller offence, and only for now. If a link on our own site brought you here, tell the editor.', 'bismika' ) ),
			array( __( 'Opposed to his face', 'bismika' ), __( 'Paul opposed Peter to his face at Antioch and called it the truth of the gospel. Our firewall opposed this request with better reason. If a link on our own site brought you here, tell the editor.', 'bismika' ) ),
			array( __( 'Burned at Geneva', 'bismika' ), __( 'Calvin’s Geneva burned Michael Servetus for doubting the Trinity. Our firewall refused this request and lit nothing. If a link on our own site brought you here, tell the editor.', 'bismika' ) ),
			array( __( 'Refused entry, like Robert Spencer', 'bismika' ), __( 'The British Home Office barred Robert Spencer and Pamela Geller from the country in 2013. Our firewall barred this request with the same efficiency. If a link on our own site brought you here, tell the editor.', 'bismika' ) ),
			array( __( 'Questions without instruments', 'bismika' ), __( 'The Inquisition asked its questions with instruments. Our firewall asked none; it stopped this request at the door. If a link on our own site brought you here, tell the editor.', 'bismika' ) ),
			array( __( 'Mutual excommunication', 'bismika' ), __( 'In 1054 Rome and Constantinople excommunicated each other. Our firewall excommunicated only this request, and it forgives quickly. If a link on our own site brought you here, tell the editor.', 'bismika' ) ),
			array( __( 'No recantation required', 'bismika' ), __( 'Galileo was made to recant for saying the earth moves. Our firewall asks no recantation; it simply said no. If a link on our own site brought you here, tell the editor.', 'bismika' ) ),
			array( __( 'Stopped on the road', 'bismika' ), __( 'Paul set out for Damascus with letters to arrest believers and was stopped on the road by a light. This request was stopped by a firewall, which is less theatrical. If a link on our own site brought you here, tell the editor.', 'bismika' ) ),
			array( __( 'A missionary at the door', 'bismika' ), __( 'Our firewall treats an unexpected request the way most households treat a missionary on the doorstep on a Saturday morning. If a link on our own site brought you here, tell the editor.', 'bismika' ) ),
			array( __( 'A dilemma with one door', 'bismika' ), __( 'David Wood’s Islamic Dilemma offers two doors and insists both are locked. Ours had one door, and it was locked against this request alone. If a link on our own site brought you here, tell the editor.', 'bismika' ) ),
			array( __( 'No theses on this door', 'bismika' ), __( 'Luther nailed ninety-five theses to a church door. Our firewall needed one rule to turn this request away. If a link on our own site brought you here, tell the editor.', 'bismika' ) ),
			array( __( 'Trent was harsher', 'bismika' ), __( 'Trent declared anathema on anyone who rejected its list of sacred books. Our firewall refused one request and declares nothing about you. If a link on our own site brought you here, tell the editor.', 'bismika' ) ),
			array( __( 'Shoebat’s security story', 'bismika' ), __( 'Walid Shoebat would tell you he once slipped past tighter checks than these. Our firewall checks the story first. If a link on our own site brought you here, tell the editor.', 'bismika' ) ),
			array( __( 'Interdict, in miniature', 'bismika' ), __( 'Popes once laid whole kingdoms under interdict and shut every church at once. Our firewall shut one door to one request. If a link on our own site brought you here, tell the editor.', 'bismika' ) ),
			array( __( 'On Ali Sina’s terms', 'bismika' ), __( 'Ali Sina dares the world to prove him wrong on his own site, under rules he wrote. Our firewall needed no rules of that kind to refuse this request. If a link on our own site brought you here, tell the editor.', 'bismika' ) ),
			array( __( 'Perish everlastingly', 'bismika' ), __( 'The Athanasian Creed warns that whoever does not keep it whole will perish everlastingly. Our firewall is milder: this request is refused, and that is all. If a link on our own site brought you here, tell the editor.', 'bismika' ) ),
			array( __( 'Two standards, one firewall', 'bismika' ), __( 'David Wood spends his videos calling the Prophet a paedophile, and in 2025 he admitted to sex with two underage girls when he was eighteen. Our firewall keeps one standard for every request. If a link on our own site brought you here, tell the editor.', 'bismika' ) ),
		),
		'404' => array(
			array( __( 'Three persons, still no page', 'bismika' ), __( 'We searched the Father, the Son and the Holy Spirit, and the page is in none of them. Try the search box below, which is only one.', 'bismika' ) ),
			array( __( 'Missing, like the ending of Mark', 'bismika' ), __( 'Mark’s Gospel lost its last verses, and later scribes wrote new ones for it. We prefer to tell you plainly that this page is gone. Search the archive instead.', 'bismika' ) ),
			array( __( 'You sought a page and found nothing', 'bismika' ), __( 'Nabeel Qureshi went seeking one thing and announced he had found another. Your search at least ends honestly. Try the search box below, which finds what you actually typed.', 'bismika' ) ),
			array( __( 'Silas could not find it either', 'bismika' ), __( 'Silas wrote about the Prophet for years under a name no one can verify. This page has a perfectly good address and still cannot be found. Search the archive below.', 'bismika' ) ),
			array( __( 'Never met, still quoted', 'bismika' ), __( 'Paul never met Jesus in the flesh, yet he wrote most of the letters that define Christianity. This page never existed, yet someone linked to it. Search the archive below.', 'bismika' ) ),
			array( __( 'Gone the way of the Comma Johanneum', 'bismika' ), __( 'The Church kept that verse for centuries before conceding no apostle wrote it. We concede at once that this page does not exist. The search box is below.', 'bismika' ) ),
			array( __( 'Not on Jay Smith’s map', 'bismika' ), __( 'Jay Smith could not find Makkah on a map older than the Qur’an, so he decided the city never existed. This page is the only thing here that is missing. Search the archive below.', 'bismika' ) ),
			array( __( 'Facing the wrong way', 'bismika' ), __( 'Dan Gibson turned the first mosques towards Petra to save his theory. Whoever linked you here turned the address the wrong way too. Search the archive below.', 'bismika' ) ),
			array( __( 'As lost as Q', 'bismika' ), __( 'Scholars built half of the Synoptic problem on Q, a source nobody has ever seen. We will build nothing on this page; it does not exist. Search the archive below.', 'bismika' ) ),
			array( __( 'Somewhere in Arabia', 'bismika' ), __( 'Paul says he went away into Arabia after his conversion and says nothing of what he did there. This page is just as undocumented. Search the archive below.', 'bismika' ) ),
			array( __( 'No autographs', 'bismika' ), __( 'No apostle’s handwriting survives, and no church claims to hold it. We cannot produce this page either. Search the archive below.', 'bismika' ) ),
			array( __( 'Did this page exist?', 'bismika' ), __( 'Robert Spencer wrote a whole book asking whether Muhammad existed. We can settle the question for this page in one line: it does not. Search the archive below.', 'bismika' ) ),
			array( __( 'Raptured without warning', 'bismika' ), __( 'Some preachers expect the faithful to vanish without warning. This page did exactly that, and no preacher saw it coming. Search the archive below.', 'bismika' ) ),
			array( __( 'Paul’s lost letters', 'bismika' ), __( 'Paul mentions letters to Corinth and to Laodicea that nobody has ever found. Add this page to the list. Search the archive below.', 'bismika' ) ),
			array( __( 'Not in the earliest manuscripts', 'bismika' ), __( 'Bible footnotes keep warning that a passage is missing from the earliest manuscripts. This page is missing from all of ours. Search the archive below.', 'bismika' ) ),
			array( __( 'Robert Morey’s evidence', 'bismika' ), __( 'Robert Morey found a moon god in ancient Arabia and never found the evidence to go with it. We looked for this page with more care, and it is not here. Search the archive below.', 'bismika' ) ),
			array( __( 'Lost in translation', 'bismika' ), __( 'Jesus spoke Aramaic, and the Gospels keep only a handful of his words in it. The rest survives in translation; this page does not survive at all. Search the archive below.', 'bismika' ) ),
			array( __( 'Added later, like an article of the creed', 'bismika' ), __( 'The Holy Spirit gained a full article of the creed at Constantinople in 381, fifty-six years after Nicaea. This page never gained an address. Search the archive below.', 'bismika' ) ),
			array( __( 'A premise that is not there', 'bismika' ), __( 'David Wood’s Islamic Dilemma rests on a premise the Qur’an never states. This link rests on a page we never wrote. Search the archive below.', 'bismika' ) ),
			array( __( 'Gone, unlike Answering Islam’s errors', 'bismika' ), __( 'Jochen Katz keeps pages online decades after we answered them. We took the opposite course with this one: it is gone. Search the archive below.', 'bismika' ) ),
			array( __( 'Hidden for thirty years', 'bismika' ), __( 'David Wood kept his sex with two underage girls quiet for three decades and confessed in 2025 only when someone was about to expose him. We hide nothing: this page simply does not exist. Search the archive below.', 'bismika' ) ),
		),
		'500' => array(
			array( __( 'A contradiction in our code', 'bismika' ), __( 'Unlike the two genealogies of Jesus, this one gets fixed, with no harmonising. It is recorded under the reference below. Try again in a moment.', 'bismika' ) ),
			array( __( 'Calmer than a Shamoun livestream', 'bismika' ), __( 'Our server failed, though it kept its temper, which puts it ahead of Sam Shamoun on most evenings. The fault is recorded under the reference below. Try again in a moment.', 'bismika' ) ),
			array( __( 'No inherited sin here', 'bismika' ), __( 'We hold that no fault passes from father to son, so this error ends with this page. It is recorded under the reference below. Try again in a moment.', 'bismika' ) ),
			array( __( 'A conversion story with gaps', 'bismika' ), __( 'This page broke halfway through its own narrative, like the “ex-Muslim” memoir that learned its Islam in an Ahmadi household and sold it to evangelicals as Sunni orthodoxy. Recorded under the reference below. Try again in a moment.', 'bismika' ) ),
			array( __( 'A fall on the Damascus road', 'bismika' ), __( 'Paul fell to the ground in a blinding light and rose preaching a gospel the disciples never taught. Our server fell too, and it will rise with nothing new. Recorded under the reference below. Try again in a moment.', 'bismika' ) ),
			array( __( 'Judas died twice', 'bismika' ), __( 'Matthew has Judas hang himself, and Acts has him fall headlong and burst open. Our server failed once, and we keep one account of it. It is recorded under the reference below. Try again in a moment.', 'bismika' ) ),
			array( __( 'Goliath, killed twice', 'bismika' ), __( 'David killed Goliath, and so, says 2 Samuel, did Elhanan. This error has a single culprit, and we know its name. It is recorded under the reference below. Try again in a moment.', 'bismika' ) ),
			array( __( 'Three equals one', 'bismika' ), __( 'Our server made an arithmetic slip. It still counts better than the Athanasian Creed, which makes three persons one God. It is recorded under the reference below. Try again in a moment.', 'bismika' ) ),
			array( __( 'Corrected in the copying', 'bismika' ), __( 'Matthew and Luke corrected Mark’s Greek and Mark’s mistakes as they copied him. We will correct this one ourselves. It is recorded under the reference below. Try again in a moment.', 'bismika' ) ),
			array( __( 'A census Rome forgot', 'bismika' ), __( 'Luke places a census of the whole Roman world under Quirinius that no Roman record mentions. This error at least left a record. It is recorded under the reference below. Try again in a moment.', 'bismika' ) ),
			array( __( 'Did they hear the voice?', 'bismika' ), __( 'Acts tells Paul’s conversion three times, and his companions hear the voice in one telling and not in another. Our error comes in one version only. It is recorded under the reference below. Try again in a moment.', 'bismika' ) ),
			array( __( 'A wrong turn at Sidon', 'bismika' ), __( 'Mark sends Jesus from Tyre through Sidon to the Sea of Galilee, a route that runs the wrong way. Our server took a wrong turn as well. It is recorded under the reference below. Try again in a moment.', 'bismika' ) ),
			array( __( 'Never claimed to be infallible', 'bismika' ), __( 'Papal infallibility became dogma in 1870. Our server has never claimed it, which is fortunate today. It is recorded under the reference below. Try again in a moment.', 'bismika' ) ),
			array( __( 'Inerrant in the missing originals', 'bismika' ), __( 'The Chicago Statement of 1978 declared the Bible free of error in its original manuscripts, which nobody possesses. Our errors we keep on file. It is recorded under the reference below. Try again in a moment.', 'bismika' ) ),
			array( __( 'Seventy or seventy-two', 'bismika' ), __( 'Luke’s manuscripts cannot agree whether Jesus sent out seventy or seventy-two. We can count our errors exactly: one. It is recorded under the reference below. Try again in a moment.', 'bismika' ) ),
			array( __( 'Which night was the supper?', 'bismika' ), __( 'The Gospels cannot agree whether the Last Supper was the Passover meal. We know exactly when this error happened. It is recorded under the reference below. Try again in a moment.', 'bismika' ) ),
			array( __( 'A smaller change than bread into flesh', 'bismika' ), __( 'Our server turned a request into an error, a smaller change than the one the Mass claims for bread. Ours, at least, can be seen. It is recorded under the reference below. Try again in a moment.', 'bismika' ) ),
			array( __( 'Ten years apart', 'bismika' ), __( 'Matthew sets the birth of Jesus under Herod and Luke at the census of Quirinius, about ten years later. We can date this error to the second. It is recorded under the reference below. Try again in a moment.', 'bismika' ) ),
			array( __( 'Name the thorn', 'bismika' ), __( 'Paul never said what his thorn in the flesh was. We can say exactly what went wrong here. It is recorded under the reference below. Try again in a moment.', 'bismika' ) ),
			array( __( 'Two Easters', 'bismika' ), __( 'East and West still keep Easter on different Sundays. Our server failed on a single date. It is recorded under the reference below. Try again in a moment.', 'bismika' ) ),
			array( __( 'Confessed only when cornered', 'bismika' ), __( 'David Wood confessed to sex with two underage girls thirty years late, and only because someone was about to expose him. Our server confesses its faults at once: this one is recorded under the reference below. Try again in a moment.', 'bismika' ) ),
		),
		'502' => array(
			array( __( 'Running on Paul’s timetable', 'bismika' ), __( 'Paul expected to be alive at the return. Our server expects to answer within a minute or two, and its record is better. Please try again shortly.', 'bismika' ) ),
			array( __( 'Waiting on Answering Islam’s corrections', 'bismika' ), __( 'Jochen Katz has had decades to correct the errors we documented, and the wait goes on. Our server needs only a minute or two. Please try again shortly.', 'bismika' ) ),
			array( __( 'Silence from on high', 'bismika' ), __( 'The server that builds our pages has stopped answering, like a prayer to the third person of the Trinity. Please try again shortly.', 'bismika' ) ),
			array( __( 'Caught up in the air', 'bismika' ), __( 'Paul told the Thessalonians that the living would be caught up to meet the Lord. They died waiting, and our server needs only a minute or two. Please try again shortly.', 'bismika' ) ),
			array( __( 'Harold Camping’s calendar', 'bismika' ), __( 'Harold Camping set the end of the world for May 2011, then for October. Our server sets no date and usually returns within a minute or two. Please try again shortly.', 'bismika' ) ),
			array( __( '1914, then 1975', 'bismika' ), __( 'The Watchtower fixed the end of the world for 1914, then pointed to 1975. Our server makes a smaller promise and keeps it. Please try again shortly.', 'bismika' ) ),
			array( __( 'The Great Disappointment', 'bismika' ), __( 'William Miller’s followers sat up through the night of 22 October 1844 for a return that never came. Our server will come back, and sooner. Please try again shortly.', 'bismika' ) ),
			array( __( 'Waiting on a Shamoun citation', 'bismika' ), __( 'A source requested from Sam Shamoun mid-livestream takes longer to arrive than this page will. Our server needs only a minute or two. Please try again shortly.', 'bismika' ) ),
			array( __( 'Purgatory, measured in seconds', 'bismika' ), __( 'The medieval Church measured purgatory in years and sold reductions. This wait is measured in seconds and costs nothing. Please try again shortly.', 'bismika' ) ),
			array( __( 'Eighteen years at Trent', 'bismika' ), __( 'The Council of Trent sat, on and off, for eighteen years. Our server needs a minute or two to finish its deliberations. Please try again shortly.', 'bismika' ) ),
			array( __( 'Faith alone will not do it', 'bismika' ), __( 'Faith alone will not bring this page back. A minute or two usually will. Please try again shortly.', 'bismika' ) ),
			array( __( 'Rapture charts', 'bismika' ), __( 'Rapture charts have promised the departure of the faithful since the 1830s. Our server promises only to return, usually within a minute or two. Please try again shortly.', 'bismika' ) ),
			array( __( 'One word, a thousand years', 'bismika' ), __( 'East and West have argued over one Latin word, filioque, for a thousand years. Our server needs a minute or two to settle its own dispute. Please try again shortly.', 'bismika' ) ),
			array( __( 'Signs of the end', 'bismika' ), __( 'Every generation of preachers has found the signs of the end in its own newspapers. This is a smaller ending, and it passes within a minute or two. Please try again shortly.', 'bismika' ) ),
			array( __( 'Shorter than Advent', 'bismika' ), __( 'Christians wait four weeks through Advent every year. Our server asks for a minute or two. Please try again shortly.', 'bismika' ) ),
			array( __( 'Still waiting on the Islamic Dilemma', 'bismika' ), __( 'We are still waiting for David Wood to quote the verse that says the Torah and the Gospel in Christian hands are intact. Our server will answer much sooner. Please try again shortly.', 'bismika' ) ),
			array( __( 'The Sabbath moved', 'bismika' ), __( 'The churches moved the day of rest from Saturday to Sunday without a word from the Torah. Our server moved nothing; it is resting for a minute or two. Please try again shortly.', 'bismika' ) ),
			array( __( 'Waiting on Jihad Watch', 'bismika' ), __( 'We have waited years for Jihad Watch to read Qur’an 9:5 with the verses around it. The server will not keep you that long. Please try again shortly.', 'bismika' ) ),
			array( __( 'Records to follow', 'bismika' ), __( 'CNN waited in vain for Walid Shoebat to produce records of his terrorist past. Our server will produce this page in a minute or two. Please try again shortly.', 'bismika' ) ),
			array( __( 'Islamization, on their schedule', 'bismika' ), __( 'Pamela Geller and Robert Spencer founded Stop Islamization of America in 2010 and have announced the takeover ever since. Their deadline keeps slipping; ours never slips past a minute or two. Please try again shortly.', 'bismika' ) ),
		),
		'503' => array(
			array( __( 'Closed for revision', 'bismika' ), __( 'The Bible passed through centuries of revision by committee. Ours takes an hour, and we will show you every change we made.', 'bismika' ) ),
			array( __( 'Back soon, no dreams required', 'bismika' ), __( 'Nabeel Qureshi waited on dreams to settle his faith. We settled on a time instead: the site reopens within the hour, with every response where you left it.', 'bismika' ) ),
			array( __( 'Gone to the upper room', 'bismika' ), __( 'The editors have withdrawn to work on the site. A little time is all it takes. Every response will be back where you left it.', 'bismika' ) ),
			array( __( 'Revised, with fewer bonfires', 'bismika' ), __( 'When the Revised Standard Version of 1952 turned Isaiah’s virgin back into a young woman, a pastor burned a copy in protest. Our revisions are quieter. Every response will be back where you left it.', 'bismika' ) ),
			array( __( 'Updated edition', 'bismika' ), __( 'The NIV was revised in 1978, in 1984 and again in 2011. We revise the site more often, and we say so each time. Every response will be back where you left it.', 'bismika' ) ),
			array( __( 'Settled in council', 'bismika' ), __( 'Bishops met at Nicaea, Constantinople, Ephesus and Chalcedon to settle what Christians believe. Our editors need an hour to settle the site. Every response will be back where you left it.', 'bismika' ) ),
			array( __( 'Rushed to press', 'bismika' ), __( 'Erasmus printed his Greek New Testament in a hurry in 1516 and filled its gaps from the Latin. We take our time. Every response will be back where you left it.', 'bismika' ) ),
			array( __( 'An epistle of straw', 'bismika' ), __( 'Luther moved James to the back of his Bible and called it an epistle of straw. We remove nothing, and the site returns whole. Every response will be back where you left it.', 'bismika' ) ),
			array( __( 'Shorter than Vatican II', 'bismika' ), __( 'The Second Vatican Council took three years to update the Church. We need about an hour. Every response will be back where you left it.', 'bismika' ) ),
			array( __( 'A hammer and a door', 'bismika' ), __( 'Luther needed a door and a hammer. We need an hour and a server. Every response will be back where you left it.', 'bismika' ) ),
			array( __( 'Making a good one better', 'bismika' ), __( 'The King James translators said they set out to make a good translation better. We are doing the same to this site, and faster. Every response will be back where you left it.', 'bismika' ) ),
			array( __( 'Answering Islam never closes for repairs', 'bismika' ), __( 'Answering Islam leaves pages untouched for decades after we answer them. We close for an hour to keep ours current. Every response will be back where you left it.', 'bismika' ) ),
			array( __( 'Four centuries for the Trinity', 'bismika' ), __( 'The Trinity took four centuries and several councils to finish. Our maintenance takes an hour. Every response will be back where you left it.', 'bismika' ) ),
			array( __( 'Voted in at Carthage', 'bismika' ), __( 'The councils of Hippo and Carthage voted on which books made the Bible. We vote on nothing during maintenance; we only fix things. Every response will be back where you left it.', 'bismika' ) ),
			array( __( 'Dropped in 1881', 'bismika' ), __( 'English Bibles kept the Comma Johanneum until the Revised Version of 1881. Our corrections take an hour. Every response will be back where you left it.', 'bismika' ) ),
			array( __( 'Gone tent-making', 'bismika' ), __( 'Paul stopped preaching to make tents and pay his way. Our editors have stopped to work on the site, and they will be back within the hour. Every response will be back where you left it.', 'bismika' ) ),
			array( __( 'Doctrine develops', 'bismika' ), __( 'Cardinal Newman needed a whole book to explain how Christian doctrine develops. Our site develops too, and it reopens within the hour. Every response will be back where you left it.', 'bismika' ) ),
			array( __( 'A return with a timetable', 'bismika' ), __( 'Our maintenance has a published end time, which is more than any preacher of the Second Coming has managed. Every response will be back where you left it.', 'bismika' ) ),
			array( __( 'Revised in his name', 'bismika' ), __( 'Scholars hold that others wrote several of Paul’s letters in his name. We revise only our own pages, and under our own name. Every response will be back where you left it.', 'bismika' ) ),
			array( __( 'Seventy-two translators', 'bismika' ), __( 'Legend says seventy-two translators produced identical Greek Bibles in seventy-two days. Our editors claim nothing so miraculous, only that the site will be back within the hour. Every response will be back where you left it.', 'bismika' ) ),
		),
		'db'  => array(
			array( __( 'The manuscripts are unavailable', 'bismika' ), __( 'Our database is out of reach for now. Unlike the autographs of the New Testament, it will turn up again. Please try again in a few minutes.', 'bismika' ) ),
			array( __( 'Harder to find than Silas', 'bismika' ), __( 'Our database is as hard to locate as the man behind the name Silas. Unlike him, it will turn up in a few minutes. Please try again shortly.', 'bismika' ) ),
			array( __( 'Sources temporarily missing', 'bismika' ), __( 'David Wood manages this on purpose. We managed it by accident, and our sources will be back in a few minutes. Please try again shortly.', 'bismika' ) ),
			array( __( 'Harder to reach than Q', 'bismika' ), __( 'Our sources are as hard to reach as Q today, with one difference: ours exist. Please try again in a few minutes.', 'bismika' ) ),
			array( __( 'Three centuries late', 'bismika' ), __( 'The oldest complete New Testament is about three centuries younger than Jesus. Our gap is a few minutes long. Please try again in a few minutes.', 'bismika' ) ),
			array( __( 'Nobody burned this library', 'bismika' ), __( 'Our archive is out of reach for a moment. Whatever the missionaries say about who burned Alexandria, nobody has burned this one. Please try again in a few minutes.', 'bismika' ) ),
			array( __( 'Papias, quoted only', 'bismika' ), __( 'Papias wrote five books on the sayings of Jesus, and only scraps quoted by others survive. Our database is resting, not lost. Please try again in a few minutes.', 'bismika' ) ),
			array( __( 'Marcion’s edition', 'bismika' ), __( 'Marcion cut the Bible down to one Gospel and ten letters of Paul. Our database has not been cut, only cut off for a moment. Please try again in a few minutes.', 'bismika' ) ),
			array( __( 'The Gospel of the Hebrews', 'bismika' ), __( 'Jerome said he translated a Gospel of the Hebrews, and no copy survives. Our database survives; it is unreachable for a few minutes. Please try again in a few minutes.', 'bismika' ) ),
			array( __( 'Sixteen centuries in a jar', 'bismika' ), __( 'Some early Christian books spent sixteen centuries buried in a jar near Nag Hammadi. Our data needs only a few minutes to resurface. Please try again in a few minutes.', 'bismika' ) ),
			array( __( 'Origen’s lost columns', 'bismika' ), __( 'Origen’s six-column Bible was the great reference of its day, and it is lost. Our reference shelf is only out of reach. Please try again in a few minutes.', 'bismika' ) ),
			array( __( 'Saint Christopher, removed', 'bismika' ), __( 'The Church took Saint Christopher off its universal calendar in 1969. Our database has removed nothing; it is simply offline. Please try again in a few minutes.', 'bismika' ) ),
			array( __( 'No chain of narrators', 'bismika' ), __( 'The Gospels name no chain of narrators at all. Our server has only lost its own link to the database for a moment. Please try again in a few minutes.', 'bismika' ) ),
			array( __( 'Unedited, unlike David Wood’s videos', 'bismika' ), __( 'David Wood’s videos go through an editing suite before you see them. Our database goes through nothing; it is offline for a few minutes. Please try again in a few minutes.', 'bismika' ) ),
			array( __( 'Scattered across four cities', 'bismika' ), __( 'Codex Sinaiticus is split between London, Leipzig, Sinai and Saint Petersburg. Our database sits in one place; we cannot reach it for a moment. Please try again in a few minutes.', 'bismika' ) ),
			array( __( 'Many had written before', 'bismika' ), __( 'Luke says many had written accounts before him, and none survives under its own name. Ours will be back in a few minutes. Please try again in a few minutes.', 'bismika' ) ),
			array( __( 'Rediscovered in 1873', 'bismika' ), __( 'The Didache was lost for a thousand years and turned up in a Constantinople library in 1873. We expect our data back sooner. Please try again in a few minutes.', 'bismika' ) ),
			array( __( 'Seven of thirteen', 'bismika' ), __( 'Most scholars accept only seven of Paul’s thirteen letters as his. Every line in our database is our own, and it returns shortly. Please try again in a few minutes.', 'bismika' ) ),
			array( __( 'No minutes from Nicaea', 'bismika' ), __( 'No minutes of the Council of Nicaea survive, only its creed and canons. Our records survive in full; the server cannot reach them for a moment. Please try again in a few minutes.', 'bismika' ) ),
			array( __( 'Voted on with beads', 'bismika' ), __( 'The Jesus Seminar voted with coloured beads on which sayings Jesus spoke. Our database needs no vote, only a few minutes. Please try again in a few minutes.', 'bismika' ) ),
		),
	);
	return (array) apply_filters( 'bismika_notice_quips', $q[ $code ] ?? array(), $code );
}

/* ---------------------------------------------------------------
   Rendering: which notice this request draws
   --------------------------------------------------------------- */

/** The notice the 404 template draws on this request. */
function bismika_notice_current() {
	return isset( $GLOBALS['bismika_notice'] ) ? (string) $GLOBALS['bismika_notice'] : '404';
}

/** True while the site renders a notice to save it as a file. */
function bismika_notice_capturing() {
	return ! empty( $GLOBALS['bismika_notice_capture'] );
}

add_filter( 'query_vars', function ( $vars ) {
	$vars[] = 'bismika_notice';
	$vars[] = 'bismika_notice_key';
	return $vars;
} );

add_action( 'template_redirect', 'bismika_notice_route', 0 );
function bismika_notice_route() {
	$code = (string) get_query_var( 'bismika_notice' );
	$key  = (string) get_query_var( 'bismika_notice_key' );

	if ( '' !== $code && '' !== $key && hash_equals( (string) get_option( 'bismika_notice_key', '' ), $key ) && isset( bismika_notice_files()[ $code ] ) ) {
		$GLOBALS['bismika_notice']         = $code;
		$GLOBALS['bismika_notice_capture'] = true;
		bismika_notice_force_template();
		status_header( 200 );
		nocache_headers();
		return;
	}

	/* Maintenance mode from Theme Options: visitors get the 503 page, editors the site. */
	if ( bismika_opt( 'bismika_maint_on' ) && ! current_user_can( 'edit_posts' ) && ! is_admin() && ! wp_doing_cron() && ! ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
		$file = bismika_notice_dir() . '/503.html';
		status_header( 503 );
		header( 'Retry-After: 3600' );
		nocache_headers();
		if ( is_readable( $file ) ) {
			readfile( $file ); // phpcs:ignore WordPress.WP.AlternativeFunctions
			exit;
		}
		$GLOBALS['bismika_notice'] = '503';
		bismika_notice_force_template();
	}
}

/** Draw this request with the 404 template, which holds the notice pattern. */
function bismika_notice_force_template() {
	global $wp_query;
	$wp_query->set_404();
	add_filter( 'pre_get_document_title', function () {
		$n = bismika_notice_text( bismika_notice_current() );
		return ( '503' === bismika_notice_current() ? '503' : $n['label'] . ' ' . $n['number'] ) . ': ' . $n['title'] . ' | ' . get_bloginfo( 'name' );
	}, 99 );
}

/* Notice pages tell search engines to keep away. */
add_filter( 'wp_robots', function ( $robots ) {
	if ( is_404() || bismika_notice_capturing() ) {
		$robots['noindex'] = true;
		$robots['follow']  = true;
	}
	return $robots;
} );

add_action( 'wp_enqueue_scripts', function () {
	if ( is_404() ) {
		bismika_style( 'notice', 'notice.css', array( 'bismika-base', 'bismika-kapitan' ) );
		wp_enqueue_script( 'bismika-notice', BISMIKA_URI . '/assets/js/notice.js', array(), BISMIKA_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
	}
	if ( bismika_notice_capturing() ) {
		/* A saved page should not carry ads or reader statistics. */
		add_filter( 'bismika_ads_active', '__return_false' );
	}
}, 30 );

/* ---------------------------------------------------------------
   Building the saved pages
   --------------------------------------------------------------- */

/**
 * Render every notice through the site and save it, then write the drop-ins
 * and the ErrorDocument lines.
 *
 * @return array{ok:int,failed:array<string,string>,dropins:array<string,string>,htaccess:string}
 */
function bismika_notice_build() {
	$report = array( 'ok' => 0, 'failed' => array(), 'dropins' => array(), 'htaccess' => '', 'time' => time() );
	if ( ! bismika_opt( 'bismika_notice_on' ) ) {
		bismika_notice_remove();
		$report['htaccess'] = 'off';
		update_option( 'bismika_notice_report', $report, false );
		return $report;
	}

	$dir = bismika_notice_dir();
	if ( ! wp_mkdir_p( $dir ) ) {
		$report['failed']['folder'] = __( 'wp-content is not writable.', 'bismika' );
		update_option( 'bismika_notice_report', $report, false );
		return $report;
	}
	if ( ! file_exists( $dir . '/index.php' ) ) {
		file_put_contents( $dir . '/index.php', "<?php\n// Silence is golden.\n" ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	}

	$key = wp_generate_password( 32, false );
	update_option( 'bismika_notice_key', $key, false );

	foreach ( bismika_notice_files() as $code => $file ) {
		$code = (string) $code; // PHP turns the numeric keys into integers.
		$url  = add_query_arg( array( 'bismika_notice' => $code, 'bismika_notice_key' => $key ), home_url( '/' ) );
		$resp = wp_remote_get( $url, array( 'timeout' => 20, 'redirection' => 2, 'sslverify' => apply_filters( 'https_local_ssl_verify', false ), /* Loopback, as WordPress's own. */ 'headers' => array( 'Cache-Control' => 'no-cache' ) ) );
		if ( is_wp_error( $resp ) ) {
			$report['failed'][ $code ] = $resp->get_error_message();
			continue;
		}
		$html = (string) wp_remote_retrieve_body( $resp );
		if ( false === strpos( $html, 'bismika-notice__portal' ) ) {
			$report['failed'][ $code ] = sprintf( /* translators: %d: HTTP status */ __( 'The site answered with status %d and no notice.', 'bismika' ), (int) wp_remote_retrieve_response_code( $resp ) );
			continue;
		}
		$html = bismika_notice_clean( $html );
		if ( '500' === $code || 'db' === $code ) {
			/* Kept with the placeholder for the drop-in, which fills in a reference. */
			file_put_contents( $dir . '/' . $code . '.tpl.html', $html ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		}
		$static = preg_replace( '#<p class="bismika-notice__ref"[^>]*>.*?</p>#s', '', $html );
		$static = str_replace( 'under the reference below', 'in our error log', $static ); // No reference without the drop-in.
		file_put_contents( $dir . '/' . $file[0], $static ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		++$report['ok'];
	}
	delete_option( 'bismika_notice_key' );

	bismika_notice_record_hashes();
	$report['dropins']  = bismika_notice_write_dropins();
	$report['htaccess'] = bismika_notice_write_htaccess();
	update_option( 'bismika_notice_report', $report, false );
	update_option( 'bismika_notice_built', bismika_notice_signature(), false );
	return $report;
}

/**
 * Make a captured page safe to serve on its own: no inline scripts, no
 * third-party scripts, no canonical or structured data. Scripts the theme and
 * WordPress load from this site stay, so the menu and the search overlay work.
 */
function bismika_notice_clean( $html ) {
	$host = wp_parse_url( home_url(), PHP_URL_HOST );
	$html = preg_replace_callback( '#<script\b([^>]*)>(.*?)</script>#is', function ( $m ) use ( $host ) {
		$attrs = $m[1];
		if ( preg_match( '#\bsrc=["\']([^"\']+)#i', $attrs, $src ) ) {
			$h = wp_parse_url( $src[1], PHP_URL_HOST );
			return ( ! $h || $h === $host ) && false === stripos( $src[1], 'adsbygoogle' ) ? $m[0] : '';
		}
		if ( preg_match( '#type=["\'](importmap|application/json)["\']#i', $attrs ) && false === stripos( $attrs, 'ld+json' ) ) {
			return $m[0];
		}
		return '';
	}, $html );
	$html = preg_replace( '#<link[^>]+rel=["\'](canonical|shortlink|alternate|EditURI|https://api\.w\.org/|pingback)["\'][^>]*>\s*#i', '', $html );
	$html = preg_replace( '#<link[^>]+(googlesyndication|googletagmanager|google-analytics)[^>]*>\s*#i', '', $html );
	$html = preg_replace( '#<meta[^>]+(property|name)=["\'](og:|twitter:|article:|description)[^>]*>\s*#i', '', $html );
	$html = str_replace( '<head>', "<head>\n<!-- " . BISMIKA_NOTICE_MARK . ', saved ' . gmdate( 'Y-m-d H:i' ) . " UTC -->", $html );
	return $html;
}

/** Drop-in files and what each serves. */
function bismika_notice_dropins() {
	return array(
		'maintenance.php' => array( '503.html', 503, 600, false ),
		'php-error.php'   => array( '500.tpl.html', 500, 0, true ),
		'db-error.php'    => array( 'db.tpl.html', 503, 300, true ),
	);
}

/** Is this drop-in ours (or absent)? */
function bismika_notice_dropin_is_ours( $path ) {
	if ( ! file_exists( $path ) ) {
		return true;
	}
	$head = (string) file_get_contents( $path, false, null, 0, 400 ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	return false !== strpos( $head, BISMIKA_NOTICE_MARK );
}

/**
 * The exact PHP a drop-in carries. Deterministic, so the theme can later prove
 * a drop-in is still the one it wrote (bismika_notice_tampered) and vouch for
 * it to WP Perf Shield by hash (bismika_notice_vouchers).
 */
function bismika_notice_dropin_code( $name ) {
	$all = bismika_notice_dropins();
	if ( ! isset( $all[ $name ] ) ) {
		return '';
	}
	$d = $all[ $name ];
	$status = array( 500 => 'Internal Server Error', 503 => 'Service Unavailable' );
	$code   = "<?php\n"
		. '/* ' . BISMIKA_NOTICE_MARK . ": written by the Bismika Allahuma theme (BMK). Switching to another theme removes this file. */\n"
		. "defined( 'ABSPATH' ) || exit;\n"
		. '$bismika_file = __DIR__ . ' . var_export( '/bismika-notices/' . $d[0], true ) . ";\n"
		. ( $d[3] ? "\$bismika_ref = strtoupper( bin2hex( random_bytes( 4 ) ) );\n" : '' )
		. ( 'php-error.php' === $name ? "if ( isset( \$error ) && is_array( \$error ) ) {\n\terror_log( sprintf( '[Bismika notice] ref %s: %s in %s on line %d', \$bismika_ref, isset( \$error['message'] ) ? \$error['message'] : '', isset( \$error['file'] ) ? \$error['file'] : '', isset( \$error['line'] ) ? (int) \$error['line'] : 0 ) );\n}\n" : '' )
		. ( 'db-error.php' === $name ? "error_log( '[Bismika notice] ref ' . \$bismika_ref . ': database connection failed' );\n" : '' )
		. "if ( ! headers_sent() ) {\n"
		. "\theader( ( isset( \$_SERVER['SERVER_PROTOCOL'] ) ? \$_SERVER['SERVER_PROTOCOL'] : 'HTTP/1.1' ) . ' " . $d[1] . ' ' . $status[ $d[1] ] . "', true, " . $d[1] . " );\n"
		. "\theader( 'Content-Type: text/html; charset=utf-8' );\n"
		. "\theader( 'Cache-Control: no-store, max-age=0' );\n"
		. ( $d[2] ? "\theader( 'Retry-After: " . $d[2] . "' );\n" : '' )
		. "}\n"
		. "if ( is_readable( \$bismika_file ) ) {\n"
		. ( $d[3] ? "\techo str_replace( '{{BISMIKA_REF}}', \$bismika_ref, file_get_contents( \$bismika_file ) );\n" : "\treadfile( \$bismika_file );\n" )
		. "} else {\n"
		. "\techo '<!doctype html><meta charset=\"utf-8\"><title>Bismika Allahuma</title><p style=\"font:18px Georgia,serif;margin:4em auto;max-width:34em\">The site is unavailable for a moment. Please try again shortly.</p>';\n"
		. "}\n";
	return $code;
}

/** Write the three drop-ins, skipping any that belong to someone else. */
function bismika_notice_write_dropins() {
	$out = array();
	foreach ( array_keys( bismika_notice_dropins() ) as $name ) {
		$path = trailingslashit( WP_CONTENT_DIR ) . $name;
		if ( ! bismika_notice_dropin_is_ours( $path ) ) {
			$out[ $name ] = 'foreign';
			continue;
		}
		$out[ $name ] = false !== file_put_contents( $path, bismika_notice_dropin_code( $name ) ) ? 'written' : 'failed'; // phpcs:ignore WordPress.WP.AlternativeFunctions
	}
	return $out;
}

/** sha256 of every saved page, recorded at build time. */
function bismika_notice_record_hashes() {
	$dir    = bismika_notice_dir();
	$hashes = array();
	foreach ( (array) glob( $dir . '/*.html' ) as $f ) {
		$hashes[ basename( $f ) ] = hash_file( 'sha256', $f );
	}
	update_option( 'bismika_notice_hashes', $hashes, false );
	return $hashes;
}

/**
 * Notice files that are no longer what the theme wrote: a drop-in carrying
 * our marker with different code, or a saved page whose hash moved.
 *
 * @return array<string,string> absolute path => reason
 */
function bismika_notice_tampered() {
	$out = array();
	if ( ! bismika_opt( 'bismika_notice_on' ) || ! get_option( 'bismika_notice_built' ) ) {
		return $out;
	}
	foreach ( array_keys( bismika_notice_dropins() ) as $name ) {
		$path = trailingslashit( WP_CONTENT_DIR ) . $name;
		if ( file_exists( $path ) && bismika_notice_dropin_is_ours( $path ) && (string) file_get_contents( $path ) !== bismika_notice_dropin_code( $name ) ) { // phpcs:ignore WordPress.WP.AlternativeFunctions
			$out[ $path ] = __( 'Notice drop-in carries the theme marker but its code has been changed', 'bismika' );
		}
	}
	$dir = bismika_notice_dir();
	foreach ( (array) get_option( 'bismika_notice_hashes', array() ) as $file => $hash ) {
		$path = $dir . '/' . basename( $file );
		if ( file_exists( $path ) && ! hash_equals( (string) $hash, (string) hash_file( 'sha256', $path ) ) ) {
			$out[ $path ] = __( 'Saved notice page changed after the theme built it; rebuild the notice pages', 'bismika' );
		}
	}
	foreach ( (array) glob( $dir . '/*' ) as $f ) {
		if ( 'index.php' !== basename( $f ) && ! preg_match( '/\.html$/', $f ) ) {
			$out[ $f ] = __( 'Unexpected file in the notice folder', 'bismika' );
		}
	}
	return $out;
}

/**
 * What WP Perf Shield needs to accept the drop-ins as this theme's: the hash of
 * each drop-in's code and of the page it reads. Only drop-ins that are present,
 * ours and unchanged are vouched for.
 *
 * @return array<string,array{sha256:string,source:string,reads:array<string,string>}>
 */
function bismika_notice_vouchers() {
	$out = array();
	if ( ! bismika_opt( 'bismika_notice_on' ) ) {
		return $out;
	}
	$hashes = (array) get_option( 'bismika_notice_hashes', array() );
	$dir    = bismika_notice_dir();
	foreach ( bismika_notice_dropins() as $name => $d ) {
		$path = trailingslashit( WP_CONTENT_DIR ) . $name;
		$code = bismika_notice_dropin_code( $name );
		if ( ! file_exists( $path ) || ! bismika_notice_dropin_is_ours( $path ) || ! isset( $hashes[ $d[0] ] ) ) {
			continue;
		}
		$out[ $name ] = array(
			'sha256' => hash( 'sha256', $code ),
			'source' => 'BMK theme',
			'reads'  => array( $dir . '/' . $d[0] => (string) $hashes[ $d[0] ] ),
		);
	}
	return $out;
}
add_filter( 'wps_vouched_drop_ins', function ( $list ) {
	return array_merge( is_array( $list ) ? $list : array(), bismika_notice_vouchers() );
} );

/** Add or remove the ErrorDocument block in .htaccess. */
function bismika_notice_write_htaccess( $remove = false ) {
	if ( ! function_exists( 'insert_with_markers' ) ) {
		require_once ABSPATH . 'wp-admin/includes/misc.php';
	}
	if ( ! function_exists( 'get_home_path' ) ) {
		require_once ABSPATH . 'wp-admin/includes/file.php';
	}
	$file = get_home_path() . '.htaccess';
	if ( ! file_exists( $file ) || ! wp_is_writable( $file ) ) {
		return 'unavailable';
	}
	$lines = array();
	if ( ! $remove && bismika_opt( 'bismika_notice_htaccess' ) ) {
		$base = wp_parse_url( content_url( 'bismika-notices/' ), PHP_URL_PATH );
		foreach ( array( '400', '401', '403', '404', '500', '502', '503' ) as $code ) {
			$lines[] = 'ErrorDocument ' . $code . ' ' . $base . bismika_notice_files()[ $code ][0];
		}
	}
	return insert_with_markers( $file, 'Bismika notice pages', $lines ) ? ( $lines ? 'written' : 'removed' ) : 'failed';
}

/** Remove the drop-ins, the ErrorDocument lines and the saved pages. */
function bismika_notice_remove() {
	foreach ( array_keys( bismika_notice_dropins() ) as $name ) {
		$path = trailingslashit( WP_CONTENT_DIR ) . $name;
		if ( file_exists( $path ) && bismika_notice_dropin_is_ours( $path ) ) {
			wp_delete_file( $path );
		}
	}
	bismika_notice_write_htaccess( true );
	$dir = bismika_notice_dir();
	if ( is_dir( $dir ) ) {
		foreach ( (array) glob( $dir . '/*' ) as $f ) {
			wp_delete_file( $f );
		}
		@rmdir( $dir ); // phpcs:ignore WordPress.PHP.NoSilencedErrors, WordPress.WP.AlternativeFunctions
	}
	delete_option( 'bismika_notice_built' );
	delete_option( 'bismika_notice_hashes' );
}

/** What the saved pages depend on: theme version, colours, wording, menus. */
function bismika_notice_signature() {
	$keys = array( 'bismika_color_scheme', 'bismika_color_primary', 'bismika_color_dark', 'bismika_color_light_bg', 'bismika_color_text', 'bismika_color_donate', 'bismika_support_url', 'bismika_seasonal_icon', 'bismika_footer_description', 'bismika_copyright', 'bismika_contact_url', 'bismika_social_telegram', 'bismika_social_youtube', 'bismika_social_whatsapp', 'bismika_notice_on', 'bismika_notice_htaccess', 'bismika_maint_title', 'bismika_maint_text', 'bismika_maint_when', 'bismika_notice_404_title', 'bismika_notice_404_text', 'bismika_notice_500_title', 'bismika_notice_500_text', 'bismika_notice_db_title', 'bismika_notice_db_text' );
	$vals = array( BISMIKA_VERSION, get_bloginfo( 'name' ), get_bloginfo( 'description' ), get_option( 'bismika_nav_refs' ) );
	foreach ( $keys as $k ) {
		$vals[] = bismika_opt( $k );
	}
	return md5( wp_json_encode( $vals ) );
}

/** Ask for a rebuild in the background, once. */
function bismika_notice_schedule() {
	if ( ! wp_next_scheduled( 'bismika_notice_build' ) ) {
		wp_schedule_single_event( time() + 5, 'bismika_notice_build' );
	}
}
add_action( 'bismika_notice_build', 'bismika_notice_build' );

add_action( 'after_switch_theme', 'bismika_notice_schedule' );
add_action( 'bismika_options_saved', 'bismika_notice_schedule' );
add_action( 'wp_update_nav_menu', 'bismika_notice_schedule' );
add_action( 'admin_init', function () {
	if ( current_user_can( 'manage_options' ) && ! wp_doing_ajax() && get_option( 'bismika_notice_built' ) !== bismika_notice_signature() ) {
		bismika_notice_schedule();
	}
} );
add_action( 'switch_theme', 'bismika_notice_remove' );

/* Rebuild now, from the Notice Pages tab. */
add_action( 'admin_post_bismika_notice_rebuild', function () {
	if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'bismika_notice_rebuild' ) ) {
		wp_die( esc_html__( 'You are not allowed to do that.', 'bismika' ) );
	}
	bismika_notice_build();
	wp_safe_redirect( add_query_arg( array( 'page' => 'bismika-theme-options', 'tab' => 'notices' ), admin_url( 'themes.php' ) ) );
	exit;
} );

/* Status panel at the top of the Notice Pages tab. */
add_action( 'bismika_options_tab_top', function ( $tab ) {
	if ( 'notices' !== $tab ) {
		return;
	}
	$r     = (array) get_option( 'bismika_notice_report', array() );
	$base  = content_url( 'bismika-notices/' );
	$names = array( '404' => '404', '400' => '400', '401' => '401', '403' => '403', '500' => '500', '502' => '502', '503' => __( '503 maintenance', 'bismika' ), 'db' => __( '503 database', 'bismika' ) );
	$type  = empty( $r ) ? 'warning' : ( empty( $r['failed'] ) ? 'success' : 'warning' );
	echo '<div class="ba-status ba-status--' . esc_attr( $type ) . '"><p>';
	if ( empty( $r ) ) {
		esc_html_e( 'The notice pages have not been saved yet. They are built a few seconds after this screen loads, or now with the button below.', 'bismika' );
	} else {
		/* translators: 1: pages saved, 2: date */
		printf( esc_html__( '%1$d of 8 pages saved, %2$s.', 'bismika' ), (int) $r['ok'], esc_html( wp_date( 'j F Y, H:i', (int) $r['time'] ) ) );
		foreach ( (array) $r['failed'] as $code => $why ) {
			echo '<br>' . esc_html( $code . ': ' . $why );
		}
		foreach ( (array) $r['dropins'] as $name => $state ) {
			if ( 'foreign' === $state ) {
				/* translators: %s: file name */
				echo '<br>' . esc_html( sprintf( __( 'wp-content/%s belongs to another plugin and was left alone.', 'bismika' ), $name ) );
			}
		}
		if ( 'unavailable' === $r['htaccess'] ) {
			echo '<br>' . esc_html__( '.htaccess is missing or read-only, so the server keeps its own pages for 400, 401, 403, 500, 502 and 503.', 'bismika' );
		}
	}
	echo '</p></div>';
	echo '<div class="ba-card-link"><div><strong>' . esc_html__( 'Preview', 'bismika' ) . '</strong><p>';
	$links = array();
	foreach ( $names as $code => $label ) {
		$links[] = '404' === $code
			? '<a href="' . esc_url( home_url( '/bismika-page-that-does-not-exist/' ) ) . '" target="_blank">' . esc_html( $label ) . '</a>'
			: ( file_exists( bismika_notice_dir() . '/' . bismika_notice_files()[ $code ][0] ) ? '<a href="' . esc_url( $base . bismika_notice_files()[ $code ][0] ) . '" target="_blank">' . esc_html( $label ) . '</a>' : esc_html( $label ) );
	}
	echo implode( ' · ', $links ); // phpcs:ignore WordPress.Security.EscapeOutput
	echo '</p></div><a class="ba-btn-ghost" href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=bismika_notice_rebuild' ), 'bismika_notice_rebuild' ) ) . '">' . esc_html__( 'Rebuild now', 'bismika' ) . '</a></div>';
} );

/* ---------------------------------------------------------------
   Site Health: faults seen in this site's own error logs
   --------------------------------------------------------------- */

add_filter( 'site_status_tests', function ( $tests ) {
	$tests['direct']['bismika_session_gc'] = array( 'label' => __( 'PHP session clean-up setting', 'bismika' ), 'test' => 'bismika_health_session_gc' );
	$tests['direct']['bismika_memory']     = array( 'label' => __( 'PHP memory for WordPress', 'bismika' ), 'test' => 'bismika_health_memory' );
	$tests['direct']['bismika_notices']    = array( 'label' => __( 'Branded error and maintenance pages', 'bismika' ), 'test' => 'bismika_health_notices' );
	return $tests;
} );

/** session.gc_divisor = 0 writes a warning on every PHP start. */
function bismika_health_session_gc() {
	$div = (int) ini_get( 'session.gc_divisor' );
	$ok  = $div > 0;
	return array(
		'label'       => $ok ? __( 'The PHP session clean-up setting is valid', 'bismika' ) : __( 'session.gc_divisor is 0, so PHP logs a warning every time it starts', 'bismika' ),
		'status'      => $ok ? 'good' : 'recommended',
		'badge'       => array( 'label' => __( 'Performance', 'bismika' ), 'color' => 'blue' ),
		'description' => '<p>' . ( $ok ? esc_html__( 'session.gc_divisor is above zero.', 'bismika' ) : esc_html__( 'Each start of PHP adds "session.gc_divisor must be greater than 0" to error_log, and old session files are never cleared. In cPanel, open MultiPHP INI Editor and set session.gc_probability = 1 and session.gc_divisor = 1000. If the warning persists, the cron job runs a different PHP binary: ask the host to correct its php.ini.', 'bismika' ) ) . '</p>',
		'test'        => 'bismika_session_gc',
	);
}

/** The live error log recorded fatal errors at a 128 MB limit. */
function bismika_health_memory() {
	$limit = wp_convert_hr_to_bytes( (string) ini_get( 'memory_limit' ) );
	$ok    = -1 === $limit || $limit >= 256 * MB_IN_BYTES;
	return array(
		'label'       => $ok ? __( 'PHP has enough memory', 'bismika' ) : __( 'PHP memory is below 256 MB', 'bismika' ),
		'status'      => $ok ? 'good' : 'recommended',
		'badge'       => array( 'label' => __( 'Performance', 'bismika' ), 'color' => 'blue' ),
		'description' => '<p>' . esc_html( sprintf( /* translators: %s: memory limit */ __( 'memory_limit is %s. This site has run out of memory at 128 MB while building pages, which visitors see as a server error. Set memory_limit = 256M in MultiPHP INI Editor and define WP_MEMORY_LIMIT as 256M in wp-config.php.', 'bismika' ), (string) ini_get( 'memory_limit' ) ) ) . '</p>',
		'test'        => 'bismika_memory',
	);
}

function bismika_health_notices() {
	$r  = (array) get_option( 'bismika_notice_report', array() );
	$ok = ! empty( $r['ok'] ) && empty( $r['failed'] );
	return array(
		'label'       => $ok ? __( 'Branded error and maintenance pages are in place', 'bismika' ) : __( 'Branded error and maintenance pages are not fully in place', 'bismika' ),
		'status'      => $ok ? 'good' : 'recommended',
		'badge'       => array( 'label' => __( 'Bismika Allahuma', 'bismika' ), 'color' => 'blue' ),
		'description' => '<p>' . esc_html__( 'Appearance, Theme Options, Notice Pages shows each page and what failed.', 'bismika' ) . '</p>',
		'test'        => 'bismika_notices',
	);
}
