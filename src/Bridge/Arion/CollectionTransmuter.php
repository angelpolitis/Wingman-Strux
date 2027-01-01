<?php
    /**
     * Project Name:    Wingman Strux - Arion Bridge - Collection Transmuter
     * Created by:      Angel Politis
     * Creation Date:   Jul 12 2026
     * Last Modified:   Jul 12 2026
     *
     * Copyright (c) 2026 Angel Politis <apolitis@calideck.com>
     * This Source Code Form is subject to the terms of the Mozilla Public License, v. 2.0.
     * If a copy of the MPL was not distributed with this file, You can obtain one at http://mozilla.org/MPL/2.0/.
     */

    # Use the Strux.Bridge.Arion namespace.
    namespace Wingman\Strux\Bridge\Arion;

    # Import the following classes to the current scope.
    use Wingman\Arion\Payload\Interfaces\Transmuter;
    use Wingman\Strux\Collection;

    /**
     * Bridges Strux's `Collection` into the Arion `Payload` system, wrapping an already
     * validated raw array into a `Collection` instance when a payload constructor parameter
     * declares `#[CastTo(Collection::class)]` (or `Collection` is its own declared type).
     * @package Wingman\Strux\Bridge\Arion
     * @author Angel Politis <apolitis@calideck.com>
     * @since 1.0
     */
    final class CollectionTransmuter implements Transmuter {
        /**
         * {@inheritDoc}
         */
        public function transmute (mixed $value) : mixed {
            return new Collection(is_array($value) ? $value : [$value]);
        }
    }
?>