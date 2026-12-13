package org.elestya.plugins.services;

import net.kyori.adventure.text.Component;
import net.kyori.adventure.text.minimessage.MiniMessage;
import org.bukkit.plugin.Plugin;

public final class PluginMessages {

    /** Empêche l'instanciation de cette classe utilitaire. */
    private PluginMessages() {
    }

    /** Ajoute au composant fourni le préfixe MiniMessage configuré pour le plugin. */
    public static Component withPrefix(Plugin plugin, Component message) {
        String prefix = plugin.getConfig().getString("messages.prefix",
                "<bold><gradient:#efa7c2:#c1b2ef:#a4c6ed>Eléstya</gradient> <#6b6581>» </bold><reset>");
        return MiniMessage.miniMessage().deserialize(prefix).append(message);
    }
}
