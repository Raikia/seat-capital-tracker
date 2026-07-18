            function selectedFleetCategories() {
                return $('.capital-tracker-fleet-category:checked').map(function () {
                    return String($(this).val() || '');
                }).get();
            }

            function resetFleetCategoriesToDefault() {
                $('.capital-tracker-fleet-category').each(function () {
                    $(this).prop('checked', String($(this).data('default') || '') === '1');
                });
            }

            function fleetHullCategory(hull) {
                if (hull.category_key) {
                    return String(hull.category_key);
                }

                var group = String(hull.group_name || '').toLowerCase();
                var profile = String((hull.dread_weapon_profile || {}).type || '').toLowerCase();

                if (group === 'command carrier') {
                    return 'command_carrier';
                }

                if (group === 'carrier') {
                    return 'carrier';
                }

                if (group === 'force auxiliary') {
                    return 'fax';
                }

                if (group === 'lancer dreadnought' || profile === 'lancer') {
                    return 'dread_lancer';
                }

                if (group === 'dreadnought') {
                    if (profile === 'haw') {
                        return 'dread_haw';
                    }

                    if (profile === 'anti_cap') {
                        return 'dread_anticap';
                    }

                    return 'dread_other';
                }

                if (group === 'supercarrier') {
                    return 'supercarrier';
                }

                if (group === 'titan') {
                    return 'titan';
                }

                if (group === 'industrial command ship') {
                    return 'rorqual';
                }

                if (group === 'freighter') {
                    return 'freighter';
                }

                if (group === 'jump freighter') {
                    return 'jump_freighter';
                }

                return 'other';
            }

            function fleetParkingGroup(hull) {
                return hull.category_label || hull.group_name || 'Unknown';
            }
