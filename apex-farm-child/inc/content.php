<?php
/**
 * Starter content created on theme activation. Only facts supplied by the client are used.
 * Everything here can be edited later under Pages and Posts in the dashboard.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function apex_child_pages() {
	return array(
		'about' => array(
			'title' => 'About Us',
			'excerpt' => 'Apex Poultry and Livestock Farm was established in 2022 in Hima, Kasese, Uganda.',
			'content' => '<h2>Who we are</h2>
<p>Apex Poultry and Livestock Farm is a farm in Hima, Kasese, Uganda. It was established in 2022 and is owned by Ssemaganda Charles. The farm keeps poultry and livestock and serves customers who are looking for farm products and related services in the region.</p>
<h2>Our mission</h2>
<p>To care for our animals responsibly and to serve every customer honestly and reliably.</p>
<h2>Our vision</h2>
<p>To grow as a trusted farm in Kasese and to contribute to agricultural development in our community.</p>
<h2>Our values</h2>
<ul><li><strong>Animal care.</strong> Clean housing, feed, water and attention for every animal.</li><li><strong>Honest service.</strong> We tell customers what is available and at what price.</li><li><strong>Hard work.</strong> Farming is daily work, and we show up for it.</li><li><strong>Community.</strong> We want the farm to help local agriculture grow.</li></ul>
<h2>Where to find us</h2>
<p>Hima, Kasese, Uganda. Call 0753016676 or use the <a href="/contact/">contact page</a> to ask for directions.</p>
<h2>Around the farm</h2>
<p>These are real photographs of our facilities.</p>
[apex_gallery set="all"]',
		),
		'poultry' => array(
			'title' => 'Poultry',
			'excerpt' => 'Poultry products and services from Apex Poultry and Livestock Farm in Hima, Kasese.',
			'content' => '<p>Poultry is part of our farm. Below you will find the poultry products and services we have listed. Availability changes, so please call 0753016676 or send an enquiry to confirm what is ready.</p>
[apex_catalog kind="poultry" filter="yes"]
<h2>Our poultry house</h2>
[apex_gallery set="poultry"]',
		),
		'livestock' => array(
			'title' => 'Livestock',
			'excerpt' => 'Cattle, goats and other livestock from Apex Poultry and Livestock Farm in Hima, Kasese.',
			'content' => '<p>We keep livestock on the farm, including cattle and goats. Below are the livestock items we have listed. Please call 0753016676 or send an enquiry to confirm availability.</p>
[apex_catalog kind="livestock" filter="yes"]
<h2>Our sheds</h2>
[apex_gallery set="livestock"]',
		),
		'products' => array(
			'title' => 'Products',
			'excerpt' => 'The full product list from Apex Poultry and Livestock Farm in Hima, Kasese.',
			'content' => '<p>Search the farm product list or filter it by category. Prices are shown only where the farm has confirmed them. For all other items, ask us and we will reply with the current price.</p>
[apex_catalog type="product" filter="yes"]',
		),
		'services' => array(
			'title' => 'Services',
			'excerpt' => 'Farm services offered by Apex Poultry and Livestock Farm in Hima, Kasese.',
			'content' => '<p>These are the services the farm offers. If you need something that is not listed, call us and ask.</p>
[apex_catalog type="service" filter="no"]',
		),
		'contact' => array(
			'title' => 'Contact Us',
			'excerpt' => 'Call, email or send an enquiry to Apex Poultry and Livestock Farm in Hima, Kasese, Uganda.',
			'content' => '<p>We are happy to answer questions about availability, prices and visits. Call us, email us or use the form below.</p>
[apex_contact_details]
<h2>Our Farm Location</h2>
[apex_google_map]
<h2>Send an enquiry</h2>
[apex_enquiry_form]',
		),
		'privacy-policy' => array(
			'title' => 'Privacy Policy',
			'excerpt' => 'How Apex Poultry and Livestock Farm handles the information sent through this website.',
			'content' => '<p>This policy explains what information this website collects and how it is used. It applies to visitors who use the enquiry form or contact us through this site.</p>
<h2>What we collect</h2>
<p>When you send an enquiry we store your name, email address, optional phone number, optional quantity, the item you asked about and your message. We also store a one-way scrambled code made from your connection address, which we use only to block spam. We cannot turn that code back into your address.</p>
<h2>How we use it</h2>
<p>We use your details only to reply to your enquiry and to manage our sales. We do not sell your information and we do not share it with other businesses for marketing.</p>
<h2>Where it is kept</h2>
<p>Enquiries are kept in the website database and emailed to the farm. Only authorised farm staff can read them. We delete enquiries when they are no longer needed.</p>
<h2>Cookies</h2>
<p>This site uses only the cookies WordPress needs to work, such as those used when staff sign in. We do not use advertising cookies.</p>
<h2>Your choices</h2>
<p>You can ask us to show you, correct or delete the information you sent. Call 0753016676 or email the address on our contact page. We handle personal information in line with the Data Protection and Privacy Act, 2019 of Uganda.</p>
<p>Owner: Ssemaganda Charles. Location: Hima, Kasese, Uganda.</p>',
		),
	);
}

function apex_child_article() {
	return array(
		'title'   => 'Healthy Poultry and Livestock Care: Housing, Feed, Water and Hygiene Basics',
		'excerpt' => 'Practical, general guidance on housing, feed, clean water and hygiene for farmers keeping poultry and livestock in Uganda.',
		'meta'    => 'Practical guidance on housing, feed, clean water and hygiene for poultry and livestock farming in Uganda, from Apex Poultry and Livestock Farm in Kasese.',
		'content' => '<p>Whether you keep a few birds or a growing herd, healthy animals start with the same basics: a dry and airy place to live, good feed, clean water and strict hygiene. This article shares general guidance for poultry farming in Uganda and for livestock care. It is not a replacement for advice from a qualified veterinarian, who should be your first call whenever animals look sick.</p>

<h2>1. Housing that protects and lets air move</h2>
<p>Animals need shelter from rain, strong sun, wind and predators. A good shed has a solid roof, a floor that stays dry, and openings that let fresh air pass through. Poor ventilation lets ammonia from droppings and urine build up, and damp air encourages respiratory disease. Poultry houses should be safe from rats, snakes and wild birds. Cattle and goat sheds should have enough space for every animal to lie down and stand up without being pushed by others. Overcrowding is one of the most common causes of stress, fighting and disease, so give every animal room.</p>
<p>Raised, slatted floors are often used for goats because droppings fall through and the animals stay drier. For cattle, a sloped concrete floor with a feeding trough makes cleaning easier. Whatever the design, plan where water drains so that the area around the shed does not turn into mud.</p>

<h2>2. Feed that matches the animal</h2>
<p>Different animals have different needs, and the needs change with age and purpose. Chicks, growing birds and laying hens each need a different ration. Dairy cattle need good quality forage and extra nutrients when they are producing milk. Goats browse and graze, and they also benefit from quality hay or silage in the dry season. Store feed in a clean, dry, closed place so it stays free from mould, which can make animals very ill. Never feed mouldy grain or silage that smells spoiled.</p>
<p>Silage is a useful way to keep fodder for periods when pasture is short. It must be made carefully: chop the material, pack it firmly to push out air, cover it well and keep water out. A badly sealed pit spoils quickly.</p>

<h2>3. Clean water, every day</h2>
<p>Water is the most important nutrient. Animals that do not drink enough eat less, grow slowly and give less milk or fewer eggs. Provide clean water at all times and wash drinkers and troughs often, because algae and dirt carry germs. Rainwater harvesting into a covered tank is one way to keep a reliable supply, as long as the tank is covered and the roof and gutters are kept clean.</p>

<h2>4. Biosecurity and hygiene</h2>
<p>Biosecurity simply means keeping disease out and stopping it from spreading. Simple habits make a big difference:</p>
<ul>
<li>Limit visitors to animal areas, and wash hands and boots before entering.</li>
<li>Keep new animals separate for a period before joining the main group.</li>
<li>Remove manure and wet bedding regularly, and clean and disinfect equipment.</li>
<li>Separate sick animals quickly and call a veterinarian.</li>
<li>Dispose of dead animals safely so that other animals and people are not exposed.</li>
</ul>
<p>Follow the vaccination and deworming programme that your local veterinarian recommends for your area. Disease patterns differ between districts, so local advice matters.</p>

<h2>5. Watch your animals and keep records</h2>
<p>Spend time every day simply watching your animals. Healthy animals are alert, eat and drink well and move normally. Dullness, loss of appetite, diarrhoea, coughing, swollen joints or a sudden drop in milk or eggs are warning signs. Write down feed used, vaccinations, treatments, births and deaths. Records help you notice problems early and make better decisions about costs and sales.</p>

<h2>Plan, then grow step by step</h2>
<p>Good animal care is built on routine rather than on single big actions. Start with sound housing, reliable feed and water, and clean habits. Add animals only when you can look after them well. If you would like to ask about poultry or livestock from our farm in Hima, Kasese, call 0753016676 or send an enquiry through our contact page.</p>',
	);
}
