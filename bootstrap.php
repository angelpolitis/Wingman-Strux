<?php
    /**
     * Project Name:    Wingman Strux - Bootstrap
     * Created by:      Angel Politis
     * Creation Date:   Jul 12 2026
     * Last Modified:   Jul 12 2026
     *
     * Copyright (c) 2026 Angel Politis <apolitis@calideck.com>
     * This Source Code Form is subject to the terms of the Mozilla Public License, v. 2.0.
     * If a copy of the MPL was not distributed with this file, You can obtain one at http://mozilla.org/MPL/2.0/.
     */

    # Import the following classes to the current scope.
    use Wingman\Strux\Bridge\Arion\CollectionTransmuter;
    use Wingman\Strux\Collection;

    # Optional: Register Collection as an Arion Payload transmuter (only if Arion is installed).
    # This lets a Payload constructor parameter declare `#[CastTo(Collection::class)]` (or
    # simply type-hint `Collection`) and receive a fully-built Collection instance.
    if (class_exists(\Wingman\Arion\Payload\TransmuterRegistry::class)) {
        \Wingman\Arion\Payload\TransmuterRegistry::register(Collection::class, new CollectionTransmuter());
    }
?>