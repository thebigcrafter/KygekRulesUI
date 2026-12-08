<?php

/*
 * A plugin for PocketMine-MP that will show rules of a server in an UI form.
 * Copyright (C) 2020-2023 Kygekraqmak, KygekTeam
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with this program.  If not, see <https://www.gnu.org/licenses/>.
 */

declare(strict_types=1);

namespace Kygekraqmak\KygekRulesUI;

use pocketmine\event\Listener;
use pocketmine\event\player\PlayerInteractEvent;
use pocketmine\event\player\PlayerItemUseEvent;
use pocketmine\event\player\PlayerJoinEvent;
use pocketmine\item\Item;
use pocketmine\item\StringToItemParser;
use pocketmine\player\Player;
use pocketmine\plugin\PluginBase;
use pocketmine\utils\TextFormat;
use thebigcrafter\Hydrogen\HConfig;
use thebigcrafter\Hydrogen\Hydrogen;
use Vecnavium\FormsUI\SimpleForm;
use function array_filter;
use function array_values;
use function is_array;
use function is_string;
use function str_replace;

class Main extends PluginBase implements Listener {

	protected function onEnable() : void {
		$this->saveDefaultConfig();
		$this->getServer()->getPluginManager()->registerEvents($this, $this);

		$this->getServer()->getCommandMap()->register("KygekRulesUI", new Commands(
			$this, $this->getStringConfig("command-desc"),
			$this->getAliases()
		));

		Hydrogen::checkForUpdates($this);
		HConfig::verifyConfigVersion($this->getConfig(), "2.2.5");
	}

	public function onJoin(PlayerJoinEvent $event) : void {
		if (!$this->getConfig()->getNested("inventory-item.enabled", true)) {
			return;
		}

		$item = $this->createRulesItem();
		if ($item === null) {
			return;
		}

		$slot = $this->getConfig()->getNested("inventory-item.slot", 8);
		if (!is_int($slot) || $slot < 0 || $slot >= $event->getPlayer()->getInventory()->getSize()) {
			$this->getLogger()->warning("inventory-item.slot must be a valid player inventory slot");
			return;
		}

		$inventory = $event->getPlayer()->getInventory();
		$currentItem = $inventory->getItem($slot);
		if ($this->isRulesItem($currentItem)) {
			return;
		}
		if (!$currentItem->isNull()) {
			$this->getLogger()->notice("Could not give the rules item to " . $event->getPlayer()->getName() . " because slot " . $slot . " is occupied");
			return;
		}

		$inventory->setItem($slot, $item);
	}

	public function onInteract(PlayerInteractEvent $event) : void {
		if ($event->getAction() !== PlayerInteractEvent::RIGHT_CLICK_BLOCK) {
			return;
		}
		if (!$this->isRulesItem($event->getItem())) {
			return;
		}

		$event->cancel();
		$this->kygekRulesUI($event->getPlayer());
	}

	public function onItemUse(PlayerItemUseEvent $event) : void {
		if (!$this->isRulesItem($event->getItem())) {
			return;
		}

		$event->cancel();
		$this->kygekRulesUI($event->getPlayer());
	}

	public function kygekRulesUI(Player $player) : void {
		$form = new SimpleForm(function (Player $player, ?int $data = null) : bool {
			if ($data === null) {
				return true;
			}
			return true;
		});
		$title = str_replace("{player}", $player->getName(), TextFormat::colorize($this->getStringConfig("title")));
		$content = str_replace("{player}", $player->getName(), TextFormat::colorize($this->getStringConfig("content")));
		$button = str_replace("{player}", $player->getName(), TextFormat::colorize($this->getStringConfig("button")));
		$form->setTitle($title);
		$form->setContent($content);
		$form->addButton($button);
		$player->sendForm($form);
	}

	private function createRulesItem() : ?Item {
		$type = $this->getConfig()->getNested("inventory-item.item", "minecraft:book");
		if (!is_string($type)) {
			$this->getLogger()->warning("inventory-item.item must be an item identifier string");
			return null;
		}

		$item = StringToItemParser::getInstance()->parse($type);
		if ($item === null) {
			$this->getLogger()->warning("Unknown inventory-item.item identifier: " . $type);
			return null;
		}

		$name = $this->getConfig()->getNested("inventory-item.name", "§lServer Rules");
		if (!is_string($name)) {
			$name = "§lServer Rules";
		}
		$item->setCustomName(TextFormat::colorize($name));
		$namedTag = $item->getNamedTag();
		$namedTag->setString("KygekRulesUI", "rules");
		$item->setNamedTag($namedTag);

		return $item;
	}

	private function isRulesItem(Item $item) : bool {
		return $item->getNamedTag()->getString("KygekRulesUI", "") === "rules";
	}

	private function getStringConfig(string $key) : string {
		$value = $this->getConfig()->get($key, "");
		return is_string($value) ? $value : "";
	}

	/** @return list<string> */
	private function getAliases() : array {
		$value = $this->getConfig()->get("command-aliases", []);
		return is_array($value) ? array_values(array_filter($value, is_string(...))) : [];
	}

}
