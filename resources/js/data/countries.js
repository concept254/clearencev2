// [ISO2, name, dial code] - used by the application wizard (flags via flag-icons).
export const countries = [
    ['ZA', 'South Africa', '27'], ['ZW', 'Zimbabwe', '263'], ['BW', 'Botswana', '267'], ['NA', 'Namibia', '264'],
    ['ZM', 'Zambia', '260'], ['MW', 'Malawi', '265'], ['MZ', 'Mozambique', '258'], ['KE', 'Kenya', '254'],
    ['TZ', 'Tanzania', '255'], ['UG', 'Uganda', '256'], ['ET', 'Ethiopia', '251'], ['NG', 'Nigeria', '234'],
    ['GH', 'Ghana', '233'], ['CM', 'Cameroon', '237'], ['CD', 'DR Congo', '243'], ['AO', 'Angola', '244'],
    ['SZ', 'Eswatini', '268'], ['LS', 'Lesotho', '266'], ['MU', 'Mauritius', '230'], ['SO', 'Somalia', '252'],
    ['SS', 'South Sudan', '211'], ['EG', 'Egypt', '20'], ['MA', 'Morocco', '212'], ['RW', 'Rwanda', '250'],
    ['GB', 'United Kingdom', '44'], ['IE', 'Ireland', '353'], ['US', 'United States', '1'], ['CA', 'Canada', '1'],
    ['AU', 'Australia', '61'], ['NZ', 'New Zealand', '64'], ['AE', 'United Arab Emirates', '971'], ['QA', 'Qatar', '974'],
    ['SA', 'Saudi Arabia', '966'], ['KW', 'Kuwait', '965'], ['OM', 'Oman', '968'], ['BH', 'Bahrain', '973'],
    ['DE', 'Germany', '49'], ['FR', 'France', '33'], ['NL', 'Netherlands', '31'], ['BE', 'Belgium', '32'],
    ['ES', 'Spain', '34'], ['PT', 'Portugal', '351'], ['IT', 'Italy', '39'], ['CH', 'Switzerland', '41'],
    ['SE', 'Sweden', '46'], ['NO', 'Norway', '47'], ['DK', 'Denmark', '45'], ['FI', 'Finland', '358'],
    ['PL', 'Poland', '48'], ['CZ', 'Czechia', '420'], ['AT', 'Austria', '43'], ['GR', 'Greece', '30'],
    ['CN', 'China', '86'], ['JP', 'Japan', '81'], ['KR', 'South Korea', '82'], ['SG', 'Singapore', '65'],
    ['MY', 'Malaysia', '60'], ['TH', 'Thailand', '66'], ['VN', 'Vietnam', '84'], ['IN', 'India', '91'],
    ['PK', 'Pakistan', '92'], ['HK', 'Hong Kong', '852'], ['TW', 'Taiwan', '886'], ['ID', 'Indonesia', '62'],
    ['PH', 'Philippines', '63'], ['BR', 'Brazil', '55'], ['AR', 'Argentina', '54'], ['MX', 'Mexico', '52'],
    ['TR', 'Turkey', '90'], ['IL', 'Israel', '972'], ['RU', 'Russia', '7'],
];

export const iso = (name) => countries.find((c) => c[1] === name)?.[0] ?? null;
