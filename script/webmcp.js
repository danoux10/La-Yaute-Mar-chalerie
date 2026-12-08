// WebMCP : expose les informations de contact aux agents intégrés au navigateur.
if (navigator.modelContext?.registerTool) {
	navigator.modelContext.registerTool({
		name: 'get_contact_info',
		description: 'Coordonnées, prestations, tarif et zone d’intervention de La Yaute Maréchalerie (parage des chevaux, ânes et mulets).',
		inputSchema: { type: 'object', properties: {} },
		execute: async () => ({
			content: [{
				type: 'text',
				text: [
					'La Yaute Maréchalerie — Cindy Piccot Ladrey, maréchale-ferrante.',
					'Prestations : parage du cheval, de l’âne et du mulet, à domicile.',
					'Tarif : sur devis, déplacement compris.',
					'Zone : Haute-Savoie, Savoie, Ain, au départ de Viuz-en-Sallaz (74250).',
					'Téléphone : 06 37 74 33 80',
					'E-mail : piccot.cindy@gmail.com',
					'Instagram : https://www.instagram.com/la_yaute_marechalerie_74',
				].join('\n'),
			}],
		}),
	});
}
