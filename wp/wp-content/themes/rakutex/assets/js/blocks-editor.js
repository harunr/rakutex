/**
 * Shared zero-build Gutenberg block editor UI for all 18 Raku Tex blocks.
 * Renders live ServerSideRender preview + full InspectorControls for every field,
 * icon picker, media uploader, and repeater list so non-technical editors can edit everything.
 */
(function (wp) {
	'use strict';
	if (!wp || !wp.blocks || !wp.element || !wp.blockEditor || !wp.components) return;

	var el = wp.element.createElement;
	var Fragment = wp.element.Fragment;
	var registerBlockType = wp.blocks.registerBlockType;
	var InspectorControls = wp.blockEditor.InspectorControls;
	var MediaUpload = wp.blockEditor.MediaUpload;
	var MediaUploadCheck = wp.blockEditor.MediaUploadCheck;
	var useBlockProps = wp.blockEditor.useBlockProps;
	var PanelBody = wp.components.PanelBody;
	var TextControl = wp.components.TextControl;
	var TextareaControl = wp.components.TextareaControl;
	var SelectControl = wp.components.SelectControl;
	var ToggleControl = wp.components.ToggleControl;
	var Button = wp.components.Button;
	var ServerSideRender = wp.serverSideRender;

	var icons = (window.rakutexBlocksData && window.rakutexBlocksData.icons) || ['knit'];
	var iconOptions = icons.map(function (ic) { return { label: ic, value: ic }; });

	function renderField(field, value, onChange) {
		if (field.type === 'textarea') {
			return el(TextareaControl, {
				key: field.key,
				label: field.label,
				value: value || '',
				rows: field.rows || 3,
				onChange: onChange
			});
		}
		if (field.type === 'toggle') {
			return el(ToggleControl, {
				key: field.key,
				label: field.label,
				checked: !!value,
				onChange: onChange
			});
		}
		if (field.type === 'select') {
			return el(SelectControl, {
				key: field.key,
				label: field.label,
				value: value || (field.options[0] && field.options[0].value) || '',
				options: field.options,
				onChange: onChange
			});
		}
		if (field.type === 'icon') {
			return el(SelectControl, {
				key: field.key,
				label: field.label,
				value: value || 'knit',
				options: iconOptions,
				onChange: onChange
			});
		}
		if (field.type === 'image') {
			return el('div', { key: field.key, style: { marginBottom: '12px' } },
				el('p', { style: { fontWeight: 600, marginBottom: '6px' } }, field.label),
				el(MediaUploadCheck, null,
					el(MediaUpload, {
						onSelect: function (media) { onChange(media ? media.id : 0); },
						allowedTypes: ['image'],
						value: value || 0,
						render: function (obj) {
							return el('div', { style: { display: 'flex', gap: '8px', alignItems: 'center' } },
								el(Button, { variant: 'secondary', onClick: obj.open }, value ? 'Change Image' : 'Select Image'),
								value ? el(Button, { isDestructive: true, variant: 'link', onClick: function () { onChange(0); } }, 'Remove') : null
							);
						}
					})
				)
			);
		}
		return el(TextControl, {
			key: field.key,
			label: field.label,
			value: value || '',
			onChange: onChange
		});
	}

	function renderRepeater(field, items, setItems) {
		var list = Array.isArray(items) ? items : [];
		return el(PanelBody, { key: field.key, title: field.label + ' (' + list.length + ')', initialOpen: false },
			list.map(function (item, idx) {
				var row = item || {};
				return el('div', {
					key: idx,
					style: { padding: '10px', marginBottom: '10px', border: '1px solid #ddd', borderRadius: '4px', background: '#fafafa' }
				},
					el('div', { style: { display: 'flex', justifyContent: 'space-between', alignItems: 'center', marginBottom: '8px' } },
						el('strong', null, '#' + (idx + 1)),
						el(Button, {
							isDestructive: true,
							variant: 'link',
							onClick: function () {
								var next = list.slice();
								next.splice(idx, 1);
								setItems(next);
							}
						}, 'Remove')
					),
					field.subfields.map(function (sf) {
						return renderField(sf, row[sf.key], function (val) {
							var next = list.slice();
							next[idx] = Object.assign({}, row);
							next[idx][sf.key] = val;
							setItems(next);
						});
					})
				);
			}),
			el(Button, {
				variant: 'secondary',
				onClick: function () {
					var blank = {};
					field.subfields.forEach(function (sf) { blank[sf.key] = sf.default || ''; });
					setItems(list.concat([blank]));
				}
			}, '+ Add ' + (field.itemLabel || 'Item'))
		);
	}

	var BLOCK_DEFS = {
		'rakutex/hero': {
			fields: [
				{ key: 'eyebrow', label: 'Eyebrow' },
				{ key: 'heading', label: 'Heading' },
				{ key: 'accent', label: 'Heading Accent (Italic)' },
				{ key: 'lead', label: 'Lead Text', type: 'textarea' },
				{ key: 'primaryLabel', label: 'Primary Button Label' },
				{ key: 'primaryUrl', label: 'Primary Button URL' },
				{ key: 'secondaryLabel', label: 'Secondary Button Label' },
				{ key: 'secondaryUrl', label: 'Secondary Button URL' },
				{ key: 'imageId', label: 'Hero Arch Image', type: 'image' },
				{ key: 'badgeTitle', label: 'Badge Title' },
				{ key: 'badgeText', label: 'Badge Subtitle' }
			]
		},
		'rakutex/page-hero': {
			fields: [
				{ key: 'eyebrow', label: 'Eyebrow' },
				{ key: 'heading', label: 'Heading (blank = page title)' },
				{ key: 'accent', label: 'Heading Accent (Italic)' },
				{ key: 'lead', label: 'Lead Text', type: 'textarea' }
			]
		},
		'rakutex/stats': {
			fields: [
				{ key: 'ariaLabel', label: 'Accessible Label' }
			]
		},
		'rakutex/brand-strip': {
			fields: [
				{ key: 'style', label: 'Style', type: 'select', options: [{ label: 'Compact Strip (Home)', value: 'strip' }, { label: 'Deep Olive Band (About)', value: 'deep' }] },
				{ key: 'eyebrow', label: 'Eyebrow' },
				{ key: 'heading', label: 'Heading' },
				{ key: 'accent', label: 'Heading Accent (Italic)' },
				{ key: 'headingSuffix', label: 'Heading Suffix' },
				{ key: 'note', label: 'Note', type: 'textarea' }
			]
		},
		'rakutex/story-glance': {
			fields: [
				{ key: 'eyebrow', label: 'Eyebrow' },
				{ key: 'heading', label: 'Heading' },
				{ key: 'accent', label: 'Heading Accent' },
				{ key: 'headingSuffix', label: 'Heading Suffix' },
				{ key: 'body', label: 'Story Paragraphs', type: 'textarea', rows: 6 },
				{ key: 'tableTitle', label: 'Glance Table Header' }
			],
			repeaters: [
				{
					key: 'rows',
					label: 'At a Glance Rows',
					itemLabel: 'Row',
					subfields: [
						{ key: 'label', label: 'Label' },
						{ key: 'value', label: 'Value' }
					]
				}
			]
		},
		'rakutex/mission-vision': {
			repeaters: [
				{
					key: 'items',
					label: 'Cards',
					itemLabel: 'Card',
					subfields: [
						{ key: 'icon', label: 'Icon', type: 'icon', default: 'target' },
						{ key: 'title', label: 'Title' },
						{ key: 'text', label: 'Description', type: 'textarea' },
						{ key: 'highlight', label: 'Highlight (Olive Card)', type: 'toggle' }
					]
				}
			]
		},
		'rakutex/intro-pillars': {
			fields: [
				{ key: 'eyebrow', label: 'Eyebrow' },
				{ key: 'heading', label: 'Heading' },
				{ key: 'accent', label: 'Heading Accent' },
				{ key: 'text', label: 'Intro Text', type: 'textarea' },
				{ key: 'linkLabel', label: 'Link Label' },
				{ key: 'linkUrl', label: 'Link URL' }
			],
			repeaters: [
				{
					key: 'items',
					label: 'Pillars',
					itemLabel: 'Pillar',
					subfields: [
						{ key: 'icon', label: 'Icon', type: 'icon', default: 'price' },
						{ key: 'title', label: 'Title' },
						{ key: 'text', label: 'Description', type: 'textarea' }
					]
				}
			]
		},
		'rakutex/category-grid': {
			fields: [
				{ key: 'eyebrow', label: 'Eyebrow' },
				{ key: 'heading', label: 'Heading' },
				{ key: 'accent', label: 'Heading Accent' },
				{ key: 'lead', label: 'Lead Text', type: 'textarea' },
				{ key: 'showFilters', label: 'Show Family Filter Chips', type: 'toggle' },
				{ key: 'showSearch', label: 'Show Search Box', type: 'toggle' },
				{ key: 'compact', label: 'Compact Mode (Home)', type: 'toggle' },
				{ key: 'linkLabel', label: 'View All Label' },
				{ key: 'linkUrl', label: 'View All URL' }
			]
		},
		'rakutex/services-list': {
			fields: [
				{ key: 'eyebrow', label: 'Eyebrow' },
				{ key: 'heading', label: 'Heading' },
				{ key: 'accent', label: 'Heading Accent' },
				{ key: 'lead', label: 'Lead Text', type: 'textarea' },
				{ key: 'style', label: 'Layout Style', type: 'select', options: [{ label: 'Cards (Light)', value: 'cards' }, { label: 'Band (Olive)', value: 'band' }] }
			],
			repeaters: [
				{
					key: 'items',
					label: 'Services',
					itemLabel: 'Service',
					subfields: [
						{ key: 'icon', label: 'Icon', type: 'icon', default: 'sourcing' },
						{ key: 'title', label: 'Title' },
						{ key: 'text', label: 'Description', type: 'textarea' },
						{ key: 'points', label: 'Bullet Points (one per line)', type: 'textarea' }
					]
				}
			]
		},
		'rakutex/process': {
			fields: [
				{ key: 'eyebrow', label: 'Eyebrow' },
				{ key: 'heading', label: 'Heading' },
				{ key: 'accent', label: 'Heading Accent' },
				{ key: 'lead', label: 'Lead Text', type: 'textarea' },
				{ key: 'style', label: 'Display Style', type: 'select', options: [{ label: 'Grid', value: 'grid' }, { label: 'Tabs', value: 'tabs' }, { label: 'Vertical', value: 'vertical' }] }
			],
			repeaters: [
				{
					key: 'items',
					label: 'Process Phases',
					itemLabel: 'Phase',
					subfields: [
						{ key: 'phase', label: 'Phase Label (e.g. Phase 01)' },
						{ key: 'title', label: 'Title' },
						{ key: 'text', label: 'Summary', type: 'textarea' },
						{ key: 'steps', label: 'Steps (one per line)', type: 'textarea' }
					]
				}
			]
		},
		'rakutex/quality-band': {
			fields: [
				{ key: 'eyebrow', label: 'Eyebrow' },
				{ key: 'heading', label: 'Heading' },
				{ key: 'accent', label: 'Heading Accent' },
				{ key: 'text', label: 'Description', type: 'textarea' },
				{ key: 'buttonLabel', label: 'Button Label' },
				{ key: 'buttonUrl', label: 'Button URL' }
			]
		},
		'rakutex/cert-directory': {
			fields: [
				{ key: 'eyebrow', label: 'Eyebrow' },
				{ key: 'heading', label: 'Heading' },
				{ key: 'accent', label: 'Heading Accent' },
				{ key: 'lead', label: 'Lead Text', type: 'textarea' },
				{ key: 'showFilters', label: 'Show Group Filter Chips', type: 'toggle' }
			]
		},
		'rakutex/markets': {
			fields: [
				{ key: 'eyebrow', label: 'Eyebrow' },
				{ key: 'heading', label: 'Heading' },
				{ key: 'accent', label: 'Heading Accent' },
				{ key: 'lead', label: 'Lead Text', type: 'textarea' }
			],
			repeaters: [
				{
					key: 'items',
					label: 'Market Regions',
					itemLabel: 'Region',
					subfields: [
						{ key: 'region', label: 'Region Name' },
						{ key: 'countries', label: 'Countries / Notes', type: 'textarea' }
					]
				}
			]
		},
		'rakutex/leaders': {
			fields: [
				{ key: 'eyebrow', label: 'Eyebrow' },
				{ key: 'heading', label: 'Heading' },
				{ key: 'accent', label: 'Heading Accent' },
				{ key: 'lead', label: 'Lead Text', type: 'textarea' },
				{ key: 'layout', label: 'Layout', type: 'select', options: [{ label: 'Teaser (Home)', value: 'teaser' }, { label: 'Full Profile (About)', value: 'full' }] }
			]
		},
		'rakutex/roadmap': {
			fields: [
				{ key: 'eyebrow', label: 'Eyebrow' },
				{ key: 'heading', label: 'Heading' },
				{ key: 'accent', label: 'Heading Accent' },
				{ key: 'lead', label: 'Lead Text', type: 'textarea' }
			],
			repeaters: [
				{
					key: 'items',
					label: 'Milestones',
					itemLabel: 'Milestone',
					subfields: [
						{ key: 'year', label: 'Year / Target' },
						{ key: 'title', label: 'Title' },
						{ key: 'text', label: 'Description', type: 'textarea' },
						{ key: 'icon', label: 'Icon', type: 'icon', default: 'leaf' },
						{ key: 'status', label: 'Status (e.g. Active / Target)' }
					]
				}
			]
		},
		'rakutex/buyer-types': {
			fields: [
				{ key: 'eyebrow', label: 'Eyebrow' },
				{ key: 'heading', label: 'Heading' },
				{ key: 'accent', label: 'Heading Accent (Italic Gold)' }
			],
			repeaters: [
				{
					key: 'items',
					label: 'Buyer Types',
					itemLabel: 'Buyer Type',
					subfields: [
						{ key: 'title', label: 'Title' },
						{ key: 'text', label: 'Subtitle' }
					]
				}
			]
		},
		'rakutex/faq': {
			fields: [
				{ key: 'eyebrow', label: 'Eyebrow' },
				{ key: 'heading', label: 'Heading' },
				{ key: 'lead', label: 'Lead Text', type: 'textarea' }
			],
			repeaters: [
				{
					key: 'items',
					label: 'Questions',
					itemLabel: 'Question',
					subfields: [
						{ key: 'question', label: 'Question' },
						{ key: 'answer', label: 'Answer', type: 'textarea' }
					]
				}
			]
		},
		'rakutex/spec-table': {
			fields: [
				{ key: 'eyebrow', label: 'Eyebrow' },
				{ key: 'heading', label: 'Heading' },
				{ key: 'accent', label: 'Heading Accent' },
				{ key: 'lead', label: 'Lead Text', type: 'textarea' }
			],
			repeaters: [
				{
					key: 'rows',
					label: 'Specification Rows',
					itemLabel: 'Row',
					subfields: [
						{ key: 'label', label: 'Label' },
						{ key: 'value', label: 'Value' }
					]
				}
			]
		},
		'rakutex/gallery': {
			fields: [
				{ key: 'heading', label: 'Optional Heading' }
			],
			repeaters: [
				{
					key: 'images',
					label: 'Gallery Images (max 4)',
					itemLabel: 'Image',
					subfields: [
						{ key: 'id', label: 'Image', type: 'image' },
						{ key: 'caption', label: 'Caption / Alt Text' }
					]
				}
			]
		},
		'rakutex/rfq-form': {
			fields: [
				{ key: 'eyebrow', label: 'Eyebrow' },
				{ key: 'heading', label: 'Heading' },
				{ key: 'accent', label: 'Heading Accent' },
				{ key: 'lead', label: 'Lead Text', type: 'textarea' },
				{ key: 'gravityFormId', label: 'Gravity Forms ID (optional, blank = built-in RFQ form)' }
			]
		},
		'rakutex/why-sustainability': {
			fields: [
				{ key: 'eyebrow', label: 'Eyebrow' },
				{ key: 'heading', label: 'Heading' },
				{ key: 'accent', label: 'Heading Accent' },
				{ key: 'body', label: 'Body Paragraphs', type: 'textarea', rows: 5 },
				{ key: 'stat1Value', label: 'Stat 1 Value' },
				{ key: 'stat1Label', label: 'Stat 1 Label' },
				{ key: 'stat2Value', label: 'Stat 2 Value' },
				{ key: 'stat2Label', label: 'Stat 2 Label' },
				{ key: 'sourceNote', label: 'Source Note' }
			]
		},
		'rakutex/screening-pillars': {
			fields: [
				{ key: 'eyebrow', label: 'Eyebrow' },
				{ key: 'heading', label: 'Heading' },
				{ key: 'accent', label: 'Heading Accent' }
			],
			repeaters: [
				{
					key: 'items',
					label: 'Screening Pillars',
					itemLabel: 'Pillar',
					subfields: [
						{ key: 'icon', label: 'Icon', type: 'icon', default: 'leaf' },
						{ key: 'title', label: 'Title' },
						{ key: 'text', label: 'Description', type: 'textarea' }
					]
				}
			]
		},
		'rakutex/cta-band': {
			fields: [
				{ key: 'heading', label: 'Heading' },
				{ key: 'accent', label: 'Heading Accent' },
				{ key: 'text', label: 'Supporting Text (optional)', type: 'textarea' },
				{ key: 'primaryLabel', label: 'Primary Button Label' },
				{ key: 'primaryUrl', label: 'Primary Button URL' },
				{ key: 'showWhatsapp', label: 'Show WhatsApp Button', type: 'toggle' },
				{ key: 'whatsappLabel', label: 'WhatsApp Button Label' }
			]
		}
	};

	Object.keys(BLOCK_DEFS).forEach(function (blockName) {
		var def = BLOCK_DEFS[blockName];
		registerBlockType(blockName, {
			edit: function (props) {
				var attrs = props.attributes || {};
				var setAttributes = props.setAttributes;
				var blockProps = useBlockProps();

				var controls = [];
				if (def.fields && def.fields.length) {
					controls.push(
						el(PanelBody, { key: 'main', title: 'Block Settings', initialOpen: true },
							def.fields.map(function (f) {
								return renderField(f, attrs[f.key], function (val) {
									var update = {};
									update[f.key] = val;
									setAttributes(update);
								});
							})
						)
					);
				}
				if (def.repeaters && def.repeaters.length) {
					def.repeaters.forEach(function (rep) {
						controls.push(
							renderRepeater(rep, attrs[rep.key], function (nextItems) {
								var update = {};
								update[rep.key] = nextItems;
								setAttributes(update);
							})
						);
					});
				}

				return el(Fragment, null,
					el(InspectorControls, null, controls),
					el('div', blockProps,
						el(ServerSideRender, {
							block: blockName,
							attributes: attrs
						})
					)
				);
			},
			save: function () {
				return null; // Dynamic block rendered via PHP render.php
			}
		});
	});
})(window.wp);
