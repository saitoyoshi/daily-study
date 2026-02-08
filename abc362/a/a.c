#include <stdio.h>
#include <stdlib.h>
#include <string.h>

void print_min(int a, int b) {
	int c;
	if (a > b)
		c = b;
	else if (a < b)
		c = a;
	else c = a;
	printf("%d\n",c);
}
int main(void)
{
  int r,g,b;
  scanf("%d %d %d",&r,&g,&b);
  char c[10];
  scanf("%s",c);
  if (c[0] == 'R') {
	print_min(g,b);
  } else if (c[0] == 'G') {
	print_min(r,b);
  } else {
	print_min(r,g);
  }
  return 0;
}
