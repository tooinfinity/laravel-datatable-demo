import {
  Tooltip as TooltipPrimitive,
  TooltipTrigger,
  TooltipContent as TooltipContentPrimitive,
} from "@ui-sdk/react/tooltip"
import * as React from "react"

import { cn } from "@/lib/utils"

function TooltipProvider({
  delayDuration = 0,
  children,
  ...props
}: { children?: React.ReactNode; delayDuration?: number } & Omit<
  React.ComponentProps<typeof TooltipPrimitive>,
  "children"
>) {
  return (
    <TooltipPrimitive
      data-slot="tooltip-provider"
      {...props}
    >
      {children}
    </TooltipPrimitive>
  )
}

function Tooltip({
  ...props
}: React.ComponentProps<typeof TooltipPrimitive>) {
  return <TooltipPrimitive data-slot="tooltip" {...props} />
}

function TooltipContent({
  className,
  sideOffset = 4,
  children,
  ...props
}: React.ComponentProps<typeof TooltipContentPrimitive>) {
  return (
    <TooltipContentPrimitive
      data-slot="tooltip-content"
      sideOffset={sideOffset}
      className={cn(
        "bg-primary text-primary-foreground animate-in fade-in-0 zoom-in-95 data-[state=closed]:animate-out data-[state=closed]:fade-out-0 data-[state=closed]:zoom-out-95 data-[side=bottom]:slide-in-from-top-2 data-[side=left]:slide-in-from-right-2 data-[side=right]:slide-in-from-left-2 data-[side=top]:slide-in-from-bottom-2 z-50 max-w-sm rounded-md px-3 py-1.5 text-xs",
        className
      )}
      {...props}
    >
      {children}
    </TooltipContentPrimitive>
  )
}

export { Tooltip, TooltipTrigger, TooltipContent, TooltipProvider }
