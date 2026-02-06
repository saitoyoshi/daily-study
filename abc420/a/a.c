#include <stdio.h>
#include <stdlib.h>
#include <string.h>

int main(void)
{
  int x,y;
  scanf("%d %d",&x,&y);
  if ((x + y) == 24) {
	puts("12");
	return 0;
  }
  if ((x+y) == 12) {
	puts("12");
	return 0;
  }
  printf("%d\n", (x + y) % 12);
  return 0;
}
