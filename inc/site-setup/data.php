<?php
/**
 * inc/site-setup/data.php: the content decisions Site Setup applies.
 *
 * @package Bismika_Allahuma
 * @since   3.0.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Category descriptions. Written only where the current description is
 * empty, very short, repeats the name, or carries the old "blssed" typo.
 *
 * @return array<string,string> slug => description
 */
function bismika_setup_category_descriptions() {
	return array(
		'allah-god'               => 'Articles on the Islamic doctrine of God, from the proofs of His existence to the meaning of His oneness, with responses to what critics claim about the God of the Qur’an.',
		'bible'                   => 'The text and history of the Bible, examined from its manuscripts and from its own internal evidence.',
		'bible-commentary'        => 'Close readings of individual biblical passages, examining what the text says in its own language and context and how Christian interpreters have read it.',
		'bible-contradictions'    => 'Contradictions within the Bible, and between the Bible and the historical record.',
		'bible-external-errors'   => 'Places where the Bible conflicts with the historical record and with established fact outside its own pages.',
		'bible-internal-errors'   => 'Passages in which the Bible contradicts itself, set side by side and examined.',
		'christian-deception'     => 'Accounts of misleading missionary tactics directed at Muslims, documented and answered.',
		'christian-doctrines'     => 'Examinations of core Christian teachings such as the Trinity and the atonement, measured against the Bible and against the teaching of Jesus himself.',
		'christianity'            => 'Christian belief and history examined from a Muslim perspective, with responses to the arguments missionaries direct at Muslims.',
		'exegesis'                => 'Commentary on individual hadith reports, weighing their chains of transmission and their wording against the readings that critics give them.',
		'hadith'                  => 'The prophetic traditions (ḥadīth, “report”) and their authentication, with responses to the reports critics most often cite.',
		'history'                 => 'Islamic and religious history, including the early Muslim community and its relations with the Jews and Christians of its time.',
		'introducing-islam'       => 'Plain introductions to the beliefs and practice of Islam for readers meeting the religion for the first time.',
		'islam'                   => 'The beliefs, law and history of Islam, explained and defended.',
		'jerusalem'               => 'The history of Jerusalem and its place in Islam, from the Night Journey of the Prophet to the city’s Muslim centuries.',
		'jesus'                   => 'Jesus, the son of Mary, as the Qur’an presents him, and the historical questions that surround his life and message.',
		'jews-of-arabia'          => 'The Jewish tribes of Arabia in the time of the Prophet, their treaties with the Muslims and the events that ended them.',
		'makkah'                  => 'The history of Makkah and its sanctuary before and after the coming of Islam.',
		'multimedia'              => 'Audio and video presentations from Bismika Allahuma.',
		'muhammad'                => 'The life and character of the Prophet Muhammad, and responses to the charges made against him.',
		'op-ed'                   => 'Opinion and editorial writing on current events and on what is said about Islam and Muslims.',
		'paul-of-tarsus'          => 'How Paul of Tarsus reshaped the message of Jesus, examined through his letters and the early sources.',
		'polemical-rebuttals'     => 'Detailed answers to named critics and to specific arguments made against Islam, with the sources quoted in full.',
		'quran'                   => 'The Qur’an, its preservation and its interpretation, with responses to the claims made against it.',
		'quran-commentary'        => 'Commentary (tafsīr, “explanation”) on verses of the Qur’an, often those that critics quote out of context.',
		'quran-sources'           => 'Responses to the claim that the Qur’an was copied from earlier Jewish, Christian or pagan sources.',
		'quran-textual-integrity' => 'The preservation of the Qur’an from the lifetime of the Prophet to the present, and responses to claims that its text has changed.',
		'sources-of-the-bible'    => 'The documents and traditions from which the books of the Bible were assembled.',
		'women-in-islam'          => 'The position of women in Islam, drawn from the Qur’an and the Sunnah (“the established practice of the Prophet”), with responses to common charges.',
	);
}

/**
 * Categories that move under a new parent: slug => parent slug.
 *
 * @return array<string,string>
 */
function bismika_setup_category_moves() {
	return array(
		'quran-commentary'    => 'quran',
		'book-reviews'        => 'polemical-rebuttals',
		'christian-deception' => 'polemical-rebuttals',
	);
}

/** Articles stuck to the top as Editor's Picks. */
function bismika_setup_editors_picks() {
	return array( 'quran-text-divine-origin', 'an-islamic-response-to-pope-benedict-xvi', 'wood-chopped-down', 'mustafa-kemal-ataturk', 'black-stone-kaaba', 'marriage-of-aisha' );
}

/** Content of the Sitemap page. */
function bismika_setup_sitemap_content() {
	return '<!-- wp:paragraph --><p>Every page, subject and year of Bismika Allahuma in one place.</p><!-- /wp:paragraph -->'
		. "\n\n" . '<!-- wp:heading --><h2 class="wp-block-heading">Pages</h2><!-- /wp:heading -->'
		. "\n\n" . '<!-- wp:page-list /-->'
		. "\n\n" . '<!-- wp:heading --><h2 class="wp-block-heading">Subjects</h2><!-- /wp:heading -->'
		. "\n\n" . '<!-- wp:categories {"showPostCounts":true,"showHierarchy":true,"className":"bismika-sitemap-subjects"} /-->'
		. "\n\n" . '<!-- wp:heading --><h2 class="wp-block-heading">By year</h2><!-- /wp:heading -->'
		. "\n\n" . '<!-- wp:archives {"type":"yearly","showPostCounts":true,"className":"bismika-years"} /-->';
}
